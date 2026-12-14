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

## LCD configuration

Install `LiquidCrystal_PCF8574@2.3.0` through Arduino Library Manager. The sketch uses address 0x27, a 20x4 LCD, Wire bus on GPIO 21/22 and default PCF8574 mapping (RS=0, RW=1, EN=2, backlight=3, D4..D7=4..7). Initialization uses `lcd.begin(20, 4, Wire)` and `lcd.setBacklight(255)`. Verify actual backpack mapping, display geometry, backlight polarity and shared I2C operation on your device.

## Verified compilation baseline

The generic ESP32 compile passed with the replacement library and exact installed BSD-3-Clause notice. Program storage: 1,234,636 / 1,310,720 bytes (76,084 bytes remaining); static RAM: 51,952 / 327,680 bytes (275,728 bytes remaining). Static allocation is not runtime heap usage. Flash headroom is limited. No physical hardware, TLS or ingestion acceptance is claimed.

## Licensing

The sketch is distributed as source only. Libraries are installed separately. See [third-party notices](../THIRD_PARTY_NOTICES.md) and the [LCD library license](licenses/LiquidCrystal_PCF8574-2.3.0-LICENSE.txt). Do not infer permission to redistribute compiled firmware or libraries from this source-only review.
