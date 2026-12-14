# Plant BEP Dashboard

**IoT environmental monitoring and experiment-context traceability for plant bioelectric potential (BEP) research.**

Plant BEP Dashboard brings environmental sensor readings, plant and location metadata, experiment sessions and stimulus annotations into one research workspace. It is a maintained research-software edition of the system described in the ICTIIA 2026 publication.

> v1.0.0 · Owner accepted; private and not published. Original experimental records, unpublished research protocols and deployment configuration are not distributed.

## What you can do

- Monitor temperature, relative humidity, light intensity and motion with time-series charts and recent readings.
- Register plants, experiment locations and time-bounded sessions; assign specimens to acquisition channels.
- Record stimulus transitions and observations, inspect contextual readings, compare sessions, and export experiment records.
- Explore the workflow without hardware using synthetic sensor readings and local demo fixtures.
- Run a system evaluation for data completeness, sampling, experiment coverage, query performance and response times.
- Optionally connect an independently configured ESP32 device and enable authenticated live updates.

This software is a contextual traceability layer, not a replacement for a bioelectric signal recorder, a validated signal classifier, or a multi-tenant production service. The open-source edition is derived from the May 2026 implementation; the exact camera-ready evaluation commit has not been established.

## Synthetic demonstration

The following screenshots show the actual application using generated environmental readings, two synthetic experiment sessions and four stimulus annotations. They are not original paper measurements.

![Synthetic dashboard](docs/screenshots/02-dashboard.png)

![Two-session comparison](docs/screenshots/07-comparison.png)

See the [eight reviewed screenshots and provenance](docs/screenshots/README.md) and [demo walkthrough](docs/DEMO.md).

## Architecture

```mermaid
flowchart LR
    A[ESP32 environmental sensors] --> B[(PostgreSQL / Supabase)]
    B --> C[Laravel application]
    C --> D[Dashboard and experiment records]
    C --> E[CSV and JSON exports]
    F[Synthetic demo] --> B
```

Laravel 12, PostgreSQL, Blade, Tailwind CSS, locally bundled Chart.js and annotation plugin, and ESP32 firmware. Real-time WebSocket updates and external services are optional.

## Local installation

The verified CI environment uses PHP 8.3, Composer 2, Node.js 22 (22.12 or newer), npm and PostgreSQL 17. PHP's PDO PostgreSQL driver is required; PHPUnit's default test suite also uses PDO SQLite. Use a fresh database under your control, never a live research or production database.

```sh
git clone https://github.com/arifmuamardev/plant-bep-dashboard.git
cd plant-bep-dashboard
composer install
npm ci
cp .env.example .env
php artisan key:generate
# Edit .env with your isolated local database settings before proceeding.
php artisan migrate
php artisan db:seed
php artisan bep:create-admin
# Optional synthetic locations, plants and sensor records (local/testing only):
php artisan db:seed --class=DemoSeeder
npm run build
php artisan serve --host=127.0.0.1
```

Open http://127.0.0.1:8000 and sign in with your newly created administrator account. No default accounts are installed.

See [synthetic demonstration](docs/DEMO.md) for a hardware-free walkthrough.

## Testing and evaluation

```sh
php artisan test
npm run build
composer audit --locked
npm audit --package-lock-only
```

On an isolated synthetic PostgreSQL database, after creating an administrator and an example experiment, run:

```sh
php artisan app:evaluate-system --repetitions=1 --csv --extract-datasets
```

Evaluation exports are written to the local private storage disk (by default `storage/app/private/evaluation/`). These are new measurements of your installation, not reproduction of the paper's original 17,347 sensor-log records.

## Firmware and privacy

The ESP32 sketch is included as source and uses the independently installed BSD-3-Clause LiquidCrystal_PCF8574 2.3.0 LCD library. See [firmware setup and limitations](docs/FIRMWARE.md). No compiled firmware or third-party libraries are shipped. Configure your own device endpoint, least-privilege ingestion credentials and trusted root CA in the ignored device configuration header. Never embed a service-role key or bypass TLS validation. Firmware compilation and real-device ingestion validation are separate release gates.

AI and weather requests are off by default. Enabling them may send experiment context, user-provided protocols or coordinates to external providers. Telegram is optional and requires credentials; Reverb requires separate authenticated WebSocket configuration. Use only data authorized for these services. Keep confidential data and credentials outside Git.

## Research citation

Arif Mu'amar Wahid and Hidetaka Nambo, "An Integrated IoT and Cloud-Based Contextual Traceability Platform for Controlled Plant Bioelectric Potential Experiments," 2026 3rd International Conference on Technology Innovation and Its Applications (ICTIIA), pp. 1–6.

[DOI: 10.1109/ICTIIA70925.2026.11717113](https://doi.org/10.1109/ICTIIA70925.2026.11717113)

The paper reports evaluation on 17,347 contextual sensor-log rows. Synthetic examples shipped here are not the original experimental data. Use [CITATION.cff](CITATION.cff) when citing the associated work.

## License and contribution

MIT source-only release scope and attribution approved by the owner on 2026-12-14; public publication remains separately unauthorized. See [contributors and acknowledgments](CONTRIBUTORS.md), [changelog](CHANGELOG.md) and [private release candidate notes](docs/RELEASE-CANDIDATE.md). See [LICENSE](LICENSE), [third-party notices](THIRD_PARTY_NOTICES.md), [contributing](CONTRIBUTING.md), [security policy](SECURITY.md) and [release gates](docs/RELEASE-READINESS.md).
