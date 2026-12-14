# Plant BEP Dashboard v1.0.0 — OWNER ACCEPTED, NOT PUBLISHED

Initial independent source-only research software edition associated with ICTIIA 2026. The platform provides environmental telemetry, plant and experiment metadata, stimulus annotation, session comparison, export and evaluation, with an isolated synthetic demonstration. It complements an external bioelectric signal recorder; it does not measure or classify plant voltage itself.

## Included

Laravel 12 / PostgreSQL application, locally bundled chart dependencies, ESP32 chamber-monitoring sketch, setup and test instructions, synthetic examples, reviewed screenshots and provenance, attribution and MIT licensing materials (owner approved). Upgraded dependencies and opt-in external services. The replacement LCD dependency is LiquidCrystal_PCF8574 2.3.0 (BSD-3-Clause), independently installed.

## Not included

Original sensor records, unpublished protocols, deployment credentials, original private research history, publisher PDF, installed third-party libraries or compiled firmware. No prebuilt frontend binaries.

## Research and reproducibility

Associated paper: A. M. Wahid and H. Nambo, ICTIIA 2026, DOI https://doi.org/10.1109/ICTIIA70925.2026.11717113. The historical source was adapted for an independent release; the exact evaluation commit is unverified. The synthetic demo is not the original paper data.

## Limitations

Source and generic ESP32 compilation tests do not establish real hardware compatibility, TLS/RLS ingestion acceptance, or production multi-tenant security. Some labels retain Indonesian text. See docs/FIRMWARE.md, THIRD_PARTY_NOTICES.md, and docs/OWNER-ACCEPTANCE.md.

This document must not be treated as a published release. Final metadata-commit CI and all four owner acceptance requirements have passed or been approved. Explicit visibility and publication authorization remain required before tag/release publication. See [owner acceptance](OWNER-ACCEPTANCE.md).

## Verification evidence

RC2 passed application, dependency, PostgreSQL, browser, ESP32 compilation and bounded Git audit checks. The replacement LCD license matched the reviewed BSD-3-Clause text. The firmware uses 94.2% of the selected program storage partition. See [verified baseline](evidence/V1.0.0-ACCEPTANCE-BASELINE.json) and [firmware receipt](evidence/FINAL-FIRMWARE-20261214.json).
