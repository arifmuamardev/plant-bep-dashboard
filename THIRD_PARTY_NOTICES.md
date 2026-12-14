# Third-party notices — release candidate

This project is derived in part from the MIT-licensed Laravel application skeleton and uses Laravel Framework (Copyright (c) Taylor Otwell). Original Laravel-derived material retains its applicable MIT terms. See https://github.com/laravel/framework/blob/12.x/LICENSE.md and https://github.com/laravel/laravel/tree/12.x.

The proposed project license covers original project code only; it does not relicense third-party code, libraries, external services, or the associated paper. Dependency code is not vendored in this source-only release. Retain applicable copyright, license, attribution and NOTICE files when installing or redistributing dependencies or bundles.

## Lockfile inventory

The updated locks enumerate 126 Composer and 153 npm package entries (including optional platform and development packages). Composer declarations: MIT (92), BSD-3-Clause (31), alternative BSD/GPL (2), Apache-2.0 (1). npm declarations: MIT (127), ISC (7), Apache-2.0 (4), CC-BY-4.0 (1), MPL-2.0 (12), BSD-3-Clause (1), Unlicense (1). All entries have declared licenses. Nette schema and utils offer the New BSD option: https://nette.org/en/license. The MPL-2.0 packages introduced in the updated build toolchain require review of covered-file obligations before redistributing bundles or binaries. Dependencies are installed separately, not vendored. The exact installed notices and any redistribution obligations remain to be verified; metadata alone is not a compliance certification.

## Firmware and hardware libraries

The ESP32 sketch is source-only. It uses the ESP32 Arduino core and WiFiManager (tzapu), LiquidCrystal_I2C (Frank de Brabander variant), RTClib and DHT sensor library and Adafruit Unified Sensor (Adafruit), BH1750 (Christopher Laws), ArduinoJson (Benoit Blanchon). These are independently installed libraries; exact package identities, versions and applicable license texts must be verified before distributing compiled firmware or bundling libraries. No compiled firmware or third-party library copies are supplied.

## Attribution and release boundaries

Associated publication: A. M. Wahid and H. Nambo, ICTIIA 2026, DOI 10.1109/ICTIIA70925.2026.11717113. Cite the paper for research attribution; its PDF is not distributed. Confirm precise project copyright holder and contributor notices, and any applicable institutional acknowledgments, before changing repository visibility. External APIs have separate terms. The owner has confirmed permission to open-source; this notice and the proposed MIT copyright line remain subject to final owner review.

Chart.js 4.6.3 and chartjs-plugin-annotation 3.1.0 are MIT-licensed and now loaded through the locked local frontend build, rather than historical CDN scripts. See https://github.com/chartjs/Chart.js and https://github.com/chartjs/chartjs-plugin-annotation; retain their applicable license notices when redistributing built assets.
