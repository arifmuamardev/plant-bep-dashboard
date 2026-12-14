# Plant BEP Dashboard v1.0.0 — ICTIIA 2026 research software edition

Research software for environmental monitoring and experiment-context traceability in plant bioelectric potential studies. Includes ESP32 source, a Laravel/PostgreSQL application, plant and experiment management, stimulus annotation, time-series charts, comparison, CSV/JSON exports, evaluation and a synthetic demonstration.

Derived from the system associated with Arif Mu'amar Wahid and Hidetaka Nambo, ICTIIA 2026, DOI https://doi.org/10.1109/ICTIIA70925.2026.11717113. The paper reports evaluation on 17,347 contextual sensor-log records. Original records are not distributed and the exact historical evaluation commit remains unverified.

The verified baseline passed 98 PHP regression tests, 3 PostgreSQL tests, frontend build, dependency advisory checks, Chromium synthetic demonstration and generic ESP32 compilation. See [verification](VERIFICATION.md) and [screenshots](screenshots/README.md). The LCD library is separately installed LiquidCrystal_PCF8574 2.3.0 (BSD-3-Clause).

MIT-licensed source edition; third-party licenses apply separately. No confidential research data, protocols, deployment configuration, publisher PDF, installed libraries, prebuilt bundles or compiled firmware. Physical hardware, live TLS and secure ingestion remain unverified. See README.md for installation and CITATION.cff for citation.
