# Verification and reproducibility boundaries

The source edition is based on the May 2026 implementation associated with ICTIIA 2026, DOI 10.1109/ICTIIA70925.2026.11717113. The paper reports 17,347 contextual sensor-log records. This edition is adapted for independent use; it does not reproduce those original data or establish the exact paper evaluation commit.

## Verified release baseline (2026-12-14)

| Check | Result |
|---|---|
| PHP syntax and frontend build | Passed |
| PHP regression tests | 98 passed, one intentional PostgreSQL-only skip, 335 assertions |
| PostgreSQL 17 installation and evaluation | 3 passed, 41 assertions, including interactive administrator provisioning |
| Composer and npm advisory audits | Zero reported vulnerabilities at verification time |
| Chromium synthetic demonstration | Passed: two sessions, 120 environmental records, four stimulus events, zero biological voltage measurements |
| Browser requests | Non-loopback requests denied; no page errors, 5xx or blocked external requests recorded |
| ESP32 source compilation | Passed for generic ESP32 Dev Module, Arduino CLI 1.6.0 and ESP32 core 3.3.13 |
| LCD library | LiquidCrystal_PCF8574 2.3.0; exact installed BSD-3-Clause notice verified |
| Program storage | 1,234,636 / 1,310,720 bytes |
| Static RAM | 51,952 / 327,680 bytes |

The verification workflows are included in the source. These are baseline results, not a guarantee that advisory databases or third-party packages remain unchanged. Run CI for the current commit. The included eight synthetic PNGs and original receipt have pinned hashes in [screenshots/manifest.json](screenshots/manifest.json).

## Boundaries

No actual device was flashed, and physical hardware, runtime heap, live TLS/RLS and least-privilege device ingestion have not been validated for this edition. The software is a contextual traceability layer, not a biological voltage recorder or classifier. It is not a security-certified or multi-tenant production service. Source only: no original experimental data, confidential protocols, deployment credentials, prebuilt assets, installed third-party libraries or compiled firmware. The bounded source-content check is not a comprehensive security/privacy assessment. See [firmware](FIRMWARE.md), [third-party notices](../THIRD_PARTY_NOTICES.md), and [demo](DEMO.md).
