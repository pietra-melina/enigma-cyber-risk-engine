from fastapi import FastAPI
from pydantic import BaseModel
from typing import Optional, Dict, Any
import numpy as np

try:
    import joblib
    SKLEARN_AVAILABLE = True
except Exception:
    SKLEARN_AVAILABLE = False

app = FastAPI(title="Cyber Risk ML Service")

MODEL_PATH = "risk_model.joblib"
model = None
if SKLEARN_AVAILABLE:
    try:
        model = joblib.load(MODEL_PATH)
    except Exception:
        model = None


class CyberRiskIn(BaseModel):
    attempts_last_5min: int = 0
    fails_last_15min: int = 0
    consecutive_fails: int = 0
    distinct_ips_24h: int = 1
    is_new_ip: int = 0               # 0/1
    hour: int = 12                   # 0-23
    is_off_hours: int = 0            # 0/1
    user_agent_changes_24h: int = 0


def heuristic_score(x: CyberRiskIn) -> Dict[str, Any]:
    score = 0.0
    reasons = []

    if x.attempts_last_5min >= 10:
        score += 35; reasons.append("high_attempt_rate")
    elif x.attempts_last_5min >= 5:
        score += 20; reasons.append("moderate_attempt_rate")

    if x.fails_last_15min >= 10:
        score += 25; reasons.append("many_failures_15m")
    elif x.fails_last_15min >= 5:
        score += 12; reasons.append("some_failures_15m")

    if x.consecutive_fails >= 5:
        score += 20; reasons.append("consecutive_failures")
    elif x.consecutive_fails >= 3:
        score += 10; reasons.append("multiple_consecutive_failures")

    if x.distinct_ips_24h >= 4:
        score += 20; reasons.append("many_distinct_ips")
    elif x.distinct_ips_24h >= 2:
        score += 10; reasons.append("multiple_ips")

    if x.is_new_ip == 1:
        score += 10; reasons.append("new_ip")

    if x.is_off_hours == 1:
        score += 8; reasons.append("off_hours_access")

    if x.user_agent_changes_24h >= 2:
        score += 8; reasons.append("user_agent_churn")

    score = float(min(score, 100.0))
    level = "low" if score < 30 else "medium" if score < 65 else "high"

    return {"risk_score": round(score, 2), "risk_level": level, "reason": ",".join(reasons) or "normal"}


def model_score(x: CyberRiskIn) -> Optional[Dict[str, Any]]:
    if model is None:
        return None

    features = np.array([[
        x.attempts_last_5min,
        x.fails_last_15min,
        x.consecutive_fails,
        x.distinct_ips_24h,
        x.is_new_ip,
        x.hour,
        x.is_off_hours,
        x.user_agent_changes_24h
    ]], dtype=float)

    # probabilidade de classe 1 (alto risco)
    proba = float(model.predict_proba(features)[0][1]) if hasattr(model, "predict_proba") else None
    if proba is None:
        return None

    score = max(0.0, min(100.0, proba * 100.0))
    level = "low" if score < 30 else "medium" if score < 65 else "high"

    return {"risk_score": round(score, 2), "risk_level": level, "reason": "ml_model"}


@app.post("/cyber-risk-prediction")
def cyber_risk_prediction(data: CyberRiskIn):
    # 1) tenta ML "real"
    ms = model_score(data)
    if ms is not None:
        return ms

    # 2) fallback heurístico (sempre funciona)
    return heuristic_score(data)
