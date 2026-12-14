# ESP32 firmware verification

The May 2026 chamber-monitoring sketch samples DHT22 temperature/humidity, BH1750 light and PIR status, maintains RTC time, records to microSD and optionally uploads environmental readings to a separately configured Supabase project.

## Compilation

The CI job builds the actual sketch for the generic ESP32 Dev Module target (`esp32:esp32:esp32`), using Arduino CLI 1.6.0, ESP32 Arduino core 3.3.13 and explicit library versions. The hardware target is an assumption to be confirmed against the actual board. The example configuration is copied to the sketch-local header solely for compilation. Its placeholder key and CA are intentionally nonfunctional. CI does not flash a device, access a live database, or upload compiled firmware.

Install the exact dependencies in [.github/workflows/hardware-demo-verification.yml](../.github/workflows/hardware-demo-verification.yml). The Frank de Brabander / Marco Schwartz LiquidCrystal I2C variant is pinned to 1.1.2 for compatibility testing; its legacy architecture declaration and exact license require review before redistributing builds. Record installed dependency licenses and notices before distributing any binaries.

## Real-device gate

- Confirm the board variant, pin assignments, sensors, RTC, and LCD compatibility.
- Copy the example header to ignored device_config.h and provision an independently owned test project. Never use the live research database or a Supabase service-role key.
- Use the correct trusted TLS CA certificate and test successful verification and rejection of an invalid certificate.
- Configure insert-only least-privilege ingestion/RLS; check that reads, updates and deletes are denied for the device credentials.
- Keep firmware timestamp timezone aligned with IOT_SOURCE_TIMEZONE (historical firmware uses UTC+7). Validate RTC/NTP alignment and sample timestamps; record actual hardware test results.
- Validate offline SD logging, reconnect behavior and controlled test ingestion using synthetic readings only.

Compilation is not a successful hardware, TLS, or ingestion test. No real device testing is claimed.

## Verified compile receipt

GitHub Actions run 49261897819: generic ESP32 compilation passed. Program storage: 1,234,568 / 1,310,720 bytes (94%; 76,152 bytes spare). Static dynamic memory: 51,936 / 327,680 bytes (15%; runtime heap not measured). LiquidCrystal I2C 1.1.2 warned that its declared AVR architecture may be incompatible with ESP32. This is a compilation success with a compatibility warning, not real-device acceptance. Avoid adding firmware features without reviewing flash/partition capacity.

## Source-only licensing boundary

Exact installed library notices were collected in private workflow 49296281988. The ESP32 core upstream tag includes LGPL-2.1 text. Arduino's catalog reports an unknown license for LiquidCrystal I2C 1.1.2, and its inspected upstream source contains no clear license grant. Do not redistribute that library or compiled firmware until its rights are resolved or a verified replacement is adopted. The candidate distributes only the independently authored sketch and setup instructions. See ../THIRD_PARTY_NOTICES.md and evidence/RC-LICENSE-REVIEW-20261214.json.
