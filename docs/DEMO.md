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

## Verified demonstration

The automated Chromium fixture contains two synthetic light sessions, 120 environmental readings and four stimulus events, with zero biological voltage measurements. It exercises login, dashboard charts, plants and locations, session detail, CSV/JSON exports, two-session comparison, mobile navigation and logout. Non-loopback browser requests are denied. The verified run recorded no page errors, server 5xx responses or blocked external requests. See [screenshots and original synthetic receipt](screenshots/README.md) and [verification](VERIFICATION.md).

The interactive DemoSeeder described above and the automated two-session browser fixture are different examples. Neither contains original research measurements. Actual hardware and live ingestion have not been verified.
