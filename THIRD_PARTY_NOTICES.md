# Third-party notices

The original project source is MIT-licensed. Laravel-derived material retains its applicable MIT terms and Taylor Otwell copyright notice; see https://github.com/laravel/framework/blob/12.x/LICENSE.md. Third-party dependencies, external services and the associated paper are not relicensed. No installed dependencies or compiled binaries are shipped.

## Web dependencies

The locked manifests enumerate 126 Composer and 153 npm package entries (including development and optional platform variants). All have declared licenses. Composer: MIT (92), BSD-3-Clause (31), alternative BSD/GPL (2), Apache-2.0 (1). npm: MIT (127), ISC (7), Apache-2.0 (4), CC-BY-4.0 (1), MPL-2.0 (12), BSD-3-Clause (1), Unlicense (1).

- Nette schema and utils offer a BSD option. Exact locked source notices: https://github.com/nette/schema/blob/af9fa8a86bfca9b02b10346220db26e62ef942ec/license.md and https://github.com/nette/utils/blob/6bf24518accf32cf845bca305e0b92078700fd01/license.md.
- phpoption/phpoption: Apache-2.0 notice at https://github.com/schmittjoh/php-option/blob/67b192b6a42ec03944b972d6e633ddec78ad2c6d/LICENSE.
- Chart.js and chartjs-plugin-annotation are MIT licensed; the application loads locally built assets.
- MPL-2.0 Lightning CSS entries and CC-BY-4.0 caniuse-lite are development dependencies. Review applicable covered-file and attribution obligations before distributing bundles.
- Installed review on the verified Linux CI environment: 254 installed entries, 25 optional platform entries not installed, 248 notice files verified. Pusher's exact locked README contains MIT attribution; Alpine and Rolldown have upstream MIT notices. Exact historical notices for dev-only agent-base 6.0.2, dlv 1.1.3 and https-proxy-agent 5.0.1 remain unresolved despite MIT lock declarations. These dependencies are not redistributed.

## Firmware dependencies

The independently installed ESP32 Arduino core 3.3.13 upstream tag provides LGPL-2.1 text (component-specific terms may differ): https://github.com/espressif/arduino-esp32/blob/3.3.13/LICENSE.md. Its installed package lacks a root notice. The installed library notices for WiFiManager 2.0.17, Adafruit BusIO 1.17.4, RTClib 2.1.4, BH1750 1.3.0, DHT sensor library 1.4.7 and ArduinoJson 7.4.3 are MIT; Adafruit Unified Sensor 1.2.0 is Apache-2.0. The LCD library LiquidCrystal_PCF8574 2.3.0 is BSD-3-Clause; the exact license is retained in [docs/licenses](docs/licenses/LiquidCrystal_PCF8574-2.3.0-LICENSE.txt). Its installed notice matched the tagged source. The earlier ambiguous-license LiquidCrystal I2C library is not an active dependency. The replacement's 2019 reimplementation is documented upstream at https://github.com/mathertel/LiquidCrystal_PCF8574/issues/4.

Retain applicable license/copyright/NOTICE files and review redistribution obligations before distributing dependencies, prebuilt assets or firmware binaries. Lock declarations and notice checks are not a full legal compliance certification. This source-only distribution does not ship those dependencies.

See [CONTRIBUTORS.md](CONTRIBUTORS.md) for scientific acknowledgments and software attribution. The paper is cited via DOI 10.1109/ICTIIA70925.2026.11717113; its publisher PDF and experimental records are excluded.
