# Synthetic demonstration

This walkthrough uses a new local PostgreSQL database, the application and synthetic fixtures. Hardware, Supabase, Gemini, Telegram, and Reverb are not required. It is not a demonstration of actual plant electrical responses.

## 1. Prepare the workspace

Follow the local installation in the README. Keep APP_ENV=local, APP_DEBUG=false, BEP_COPILOT_ENABLED=false, BEP_WEATHER_ENABLED=false and broadcasting disabled. Do not configure external service credentials. Run the optional DemoSeeder exactly once in your disposable database; re-running it can add more readings.

The seeder creates two generic locations, example plants and 100 generated environmental readings from recent minutes. The precise values and timestamps vary by run.

## 2. Explore the dashboard

Sign in and open Dashboard. Review temperature, humidity, light and motion, the latest readings and time-series charts. Visit Plants and Locations to inspect the synthetic specimens and chambers.

## 3. Create an example experiment

Open Experiments and create an experiment with a distinctive name such as "Synthetic light session". Select a demo location and a plant from that location, choose the light stimulus and assign a channel. Set the start and end times to a window containing the recent readings (for example, the most recent hour). Confirm the displayed timezone and the configured source/display timezones before entering session boundaries.

Open the resulting session detail. Record stimulus on/off events or observations inside the session time range, then inspect how contextual readings and annotations are displayed. The assigned channel is metadata unless actual channel readings exist; the demo does not fabricate biological voltage measurements.

## 4. Export and evaluate

Use the session's CSV or JSON export. Confirm the data belongs to the synthetic session. For a second comparison session, use a distinct time window and avoid interpreting simulated readings as independent biological evidence.

Run the system evaluation command against the disposable PostgreSQL database. Review the output and exported files under storage/app/private/evaluation/. Do not commit exports or report them as the original conference evaluation.

## 5. Reset safely

Stop the local development server. Remove or recreate only the disposable database if you need a clean demo. Never run a destructive migration or reset against a real research database.

## Verification status

The initial CI verified migration, seed creation, dashboard access and a synthetic experiment evaluation/export on PostgreSQL 17. A manual interactive browser walkthrough, screenshots and actual device ingestion verification are still pending.

## Browser evidence

Private CI run 49261897819 exercised actual Chromium and generated eight screenshots. Fixture: two sessions, 120 synthetic environmental readings, four light stimulus events, no biological voltage measurements. The first desktop screens showed data successfully; the mobile overflow and empty comparison screenshot triggered UI and test improvements. Re-run and review the revised screenshots before including them in public documentation.

The revised desktop screenshots from run 49280642493 were reviewed. Comparison timed out before mobile capture; the elapsed-time defect has been corrected, with a stricter comparison test. Local chart libraries replace CDN scripts, and the next browser run checks that no non-loopback browser requests occur. Final screenshots require a successful integrated run and visual review.

## Verified corrected demonstration

Run 49286939715 passed the integrated Chromium browser verification. Eight screenshots were reviewed, including a rendered two-trial temperature comparison and a 390px mobile dashboard without page overflow. The browser rejected all non-loopback requests; no blocked requests or page errors occurred. All readings and names are synthetic. See docs/RELEASE-READINESS.md for the evidence links. Hardware and live ingestion remain unverified.
