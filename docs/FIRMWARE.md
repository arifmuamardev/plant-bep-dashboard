# ESP32 firmware verification

The May 2026 chamber-monitoring sketch samples DHT22 temperature/humidity, BH1750 light and PIR status, maintains RTC time, records to microSD and optionally uploads environmental readings to a separately configured Supabase project.

## Compilation

The CI job builds the actual sketch for the generic ESP32 Dev Module target (`esp32:esp32:esp32`), using Arduino CLI 1.6.0, ESP32 Arduino core 3.3.13 and explicit library versions. The hardware target is an assumption to be confirmed against the actual board. The example configuration is copied to the sketch-local header solely for compilation. Its placeholder key and CA are intentionally nonfunctional. CI does not flash a device, access a live database, or upload compiled firmware.

Install the exact dependencies in [.github/workflows/hardware-demo-verification.yml](../.github/workflows/hardware-demo-verification.yml). The current source uses Matthias Hertel's LiquidCrystal_PCF8574 2.3.0, BSD-3-Clause, with all architectures declared. The former LiquidCrystal I2C 1.1.2 dependency is retired because its licensing was unclear. See the pinned [upstream license](licenses/LiquidCrystal_PCF8574-2.3.0-LICENSE.txt). Record installed dependency licenses and notices before distributing any binaries.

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

## LCD replacement — RC2

The library is installed separately through Arduino Library Manager as `LiquidCrystal_PCF8574@2.3.0`. The sketch retains the 0x27 I2C address, 20x4 display, existing Wire bus on GPIO 21/22, and default PCF8574 mapping (RS=0, RW=1, EN=2, backlight=3, D4..D7=4..7). Initialization uses `lcd.begin(20, 4, Wire)` and `lcd.setBacklight(255)`. The exact tagged BSD-3-Clause notice is preserved; upstream issue https://github.com/mathertel/LiquidCrystal_PCF8574/issues/4 records the 2019 reimplementation from scratch. The prior compile warning and license gap are historical, not an assertion that the replacement has been tested on real hardware. Verify display geometry, backpack wiring, backlight polarity, all four rows, and operation alongside the RTC and BH1750 on the real device. No binaries or installed libraries are shipped.

## Final compile and license receipt — RC2

[Run 49297775991](https://github.com/arifmuamardev/plant-bep-dashboard/actions/runs/49297775991) passed both jobs. Generic ESP32 compile uses 1,234,636 / 1,310,720 bytes of program storage (76,084 bytes spare; +68 bytes vs previous LCD library) and 51,952 / 327,680 bytes of static RAM (275,728 bytes remaining; +16 bytes). The prior AVR architecture warning was absent. Installed LiquidCrystal_PCF8574 2.3.0 license matched the reviewed BSD-3-Clause notice, and the retired LCD dependency was absent. All eight installed library notice files matched their inventory hashes; the ESP32 core lacks a root notice in the installed package, but its upstream tag provides LGPL-2.1 text. See [permanent firmware receipt](evidence/FINAL-FIRMWARE-20261214.json) and [compile summary](evidence/ESP32-COMPILE-20261214.txt). Static RAM allocation does not measure runtime heap. Physical LCD, sensor, TLS and RLS ingestion acceptance remain unverified. No compiled firmware is distributed.
