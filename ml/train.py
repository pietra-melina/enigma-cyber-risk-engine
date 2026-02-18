import numpy as np
from sklearn.linear_model import LogisticRegression
from sklearn.model_selection import train_test_split
import joblib

rng = np.random.default_rng(42)

# features: [attempts_5m, fails_15m, consec_fails, distinct_ips_24h, is_new_ip, hour, off_hours, ua_changes]
N = 4000
X = np.zeros((N, 8), dtype=float)

X[:,0] = rng.integers(0, 15, size=N)   # attempts_5m
X[:,1] = rng.integers(0, 20, size=N)   # fails_15m
X[:,2] = rng.integers(0, 8, size=N)    # consec_fails
X[:,3] = rng.integers(1, 7, size=N)    # distinct_ips
X[:,4] = rng.integers(0, 2, size=N)    # new_ip
X[:,5] = rng.integers(0, 24, size=N)   # hour
X[:,6] = ((X[:,5] < 7) | (X[:,5] > 20)).astype(int)  # off_hours
X[:,7] = rng.integers(0, 5, size=N)    # ua_changes

# regra para gerar label (alto risco) — serve como "ground truth" sintético
risk = (
    0.08 * X[:,0] +
    0.06 * X[:,1] +
    0.12 * X[:,2] +
    0.10 * X[:,3] +
    0.25 * X[:,4] +
    0.10 * X[:,6] +
    0.08 * X[:,7]
)

# transforma em prob e amostra label
p = 1 / (1 + np.exp(- (risk - 1.3)))
y = rng.binomial(1, p)

X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)

clf = LogisticRegression(max_iter=300)
clf.fit(X_train, y_train)

acc = clf.score(X_test, y_test)
print("test accuracy:", round(acc, 3))

joblib.dump(clf, "risk_model.joblib")
print("saved risk_model.joblib")
