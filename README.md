# ENIGMA Cyber Risk Engine

ENIGMA is a Dockerized SecOps/Data Science MVP that automates two core cybersecurity capabilities in one workflow:

1. **Encryption at rest** for user-submitted payloads
2. **Real-time cyber risk prediction** using an ML microservice

The platform is designed to demonstrate how applied data science can support secure-by-design product decisions in operational environments.

## Project Focus

- **Security Engineering**: plaintext is never persisted; payloads are stored only as encrypted ciphertext plus evidence metadata.
- **Data Science for Cyber Risk**: user behavior features are transformed into ML inputs and converted into interpretable risk outputs (`risk_score`, `risk_level`, `reason`).
- **MLOps-minded Architecture**: Laravel application + FastAPI model service, containerized end-to-end for reproducible local execution.

## Professional Data Scientist Perspective

This project reflects a practical DS approach for cybersecurity systems:

- translate operational events into measurable features
- combine deterministic controls (hashing/encryption/audit logs) with probabilistic risk scoring
- prioritize explainable outputs for stakeholders (security teams, product owners, compliance)
- keep resilience via fallback heuristics when model artifacts are unavailable

In short, ENIGMA demonstrates how to bridge **software engineering, ML inference, and security telemetry** in a production-oriented MVP.

## Architecture

- `app` - Laravel 12 (PHP-FPM)
- `nginx` - reverse proxy/web server
- `db` - MySQL 8
- `ml` - FastAPI + scikit-learn risk service

## Core User Flow

1. Authenticated user submits payload (`/payloads/create`)
2. Backend computes SHA-256 + encrypts payload (`Crypt::encryptString`)
3. System stores only encrypted data + evidence metadata (`evidence_id`, `sha256`)
4. Features are sent to ML endpoint: `POST /cyber-risk-prediction`
5. Risk event is persisted and visualized on dashboard

## Run Locally

```bash
docker compose up -d
docker compose exec -T app php artisan optimize:clear
docker compose exec -T app php artisan migrate:fresh --seed --force
```

Open: `http://localhost:8080`

## Default Credentials

- Admin: `admin@example.com` / `admin123`
- Demo user: `user@example.com` / `user12345`

## Demo Routes

- `/payloads` - encrypted payload history
- `/payloads/create` - new encrypted payload submission
- `/dashboard` - risk events + payload metrics
- `/lab` - legacy enigma/lab flow
- `/modules` and `/cases` - admin-only management

## Notes

- Plaintext is not stored in the database.
- Ciphertext is never exposed in the UI.
- Payload submission is rate-limited (`throttle:10,1`).
- Mutable HTTP actions are audited (`POST/PUT/PATCH/DELETE`).
