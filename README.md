# Plant BEP Dashboard — ICTIIA research-software edition

A contextual traceability platform for plant bioelectric potential (BEP) experiments: environmental telemetry, plant metadata, experiment sessions, event/stimulus annotation, charts, session comparison and synthetic data simulation.

**Private release preparation, not a published or security-certified release.** This candidate derives from the preserved May 2026 implementation; exact camera-ready evaluation commit is not established. The original research data is not distributed. The platform supplements an external BEP recorder, not a replacement for it.

## Research citation

Arif Mu'amar Wahid and Hidetaka Nambo, "An Integrated IoT and Cloud-Based Contextual Traceability Platform for Controlled Plant Bioelectric Potential Experiments," 2026 3rd International Conference on Technology Innovation and Its Applications (ICTIIA), pp. 1–6. [DOI: 10.1109/ICTIIA70925.2026.11717113](https://doi.org/10.1109/ICTIIA70925.2026.11717113).

The paper evaluated 17,347 sensor-log rows. Demo data here is synthetic, not the original evaluation.

## Draft local installation (not yet verified)

Use PHP 8.2+, Composer, Node.js/npm and a fresh PostgreSQL database. Never connect this candidate to the research or production database.

```sh
composer install
npm ci
cp .env.example .env
php artisan key:generate
# Configure an isolated local database in .env before migration.
php artisan migrate
php artisan db:seed
php artisan bep:create-admin
# Optional synthetic locations/plants/sensor logs, local/testing only:
php artisan db:seed --class=DemoSeeder
npm run build
php artisan serve --host=127.0.0.1
```

Open http://127.0.0.1:8000 with the newly created administrator. No default accounts are installed. Test with `php artisan test` and `npm run build`. For system evaluation, use `php artisan app:evaluate-system --repetitions=1 --csv --extract-datasets` against a disposable synthetic database only.

## Device and external services

The firmware is source-only: copy the example device header to the ignored local configuration file, configure your own project, least-privilege ingestion access and trusted root CA. Never use a service-role key or bypass certificate verification. Firmware compilation, RLS and TLS acceptance remain gates.

External AI is disabled by default. Enabling it sends selected prompts, telemetry summaries and user-provided protocol content to Gemini. Weather requests are disabled by default; setting BEP_WEATHER_ENABLED=true may transmit coordinates to Open-Meteo, and Telegram alerting sends alert text to the configured destination. Use only data you are authorized to share. WebSockets require explicitly configured Reverb and authenticated private-channel verification. The historical code is a single-lab application, not a hardened multi-tenant service. Do not configure external services or WebSockets until the privacy and security gates are verified. The proposed MIT license is staged in LICENSE for owner review before publication. See THIRD_PARTY_NOTICES.md and docs/RELEASE-READINESS.md.
