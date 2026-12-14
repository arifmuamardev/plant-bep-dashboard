# Third-party notices — release candidate

This project is derived in part from the MIT-licensed Laravel application skeleton and uses Laravel Framework (Copyright (c) Taylor Otwell). Original Laravel-derived material retains its applicable MIT terms. See https://github.com/laravel/framework/blob/12.x/LICENSE.md and https://github.com/laravel/laravel/tree/12.x.

The proposed project license covers original project code only; it does not relicense third-party code, libraries, external services, or the associated paper. Dependency code is not vendored in this source-only release. Retain applicable copyright, license, attribution and NOTICE files when installing or redistributing dependencies or bundles.

## Lockfile inventory

The historical source-only audit enumerated 126 Composer package entries and 177 npm package entries (including development and optional platform packages). PHP declarations include MIT, BSD-3-Clause, ISC, Apache-2.0 and alternative Nette licenses. Nette schema and utils offer the New BSD option: https://nette.org/en/license. npm declarations include MIT, ISC, Apache-2.0, CC-BY-4.0, BSD-3-Clause and Unlicense. The missing lockfile declaration for xmlhttprequest-ssl 2.1.2 is provisionally reconciled to MIT by the package README, upstream license (Copyright (c) 2010 passive.ly LLC) and versioned WebJars metadata: https://www.npmjs.com/package/xmlhttprequest-ssl/v/2.1.2 and https://github.com/mjwwit/node-XMLHttpRequest/blob/master/LICENSE. Verify the exact installed package contents and retain notices before redistributing builds. Lockfile metadata alone is not a license-compliance certification.

## Firmware and hardware libraries

The ESP32 sketch is source-only. It uses the ESP32 Arduino core and WiFiManager (tzapu), LiquidCrystal_I2C (Frank de Brabander variant), RTClib and DHT sensor library and Adafruit Unified Sensor (Adafruit), BH1750 (Christopher Laws), ArduinoJson (Benoit Blanchon). These are independently installed libraries; exact package identities, versions and applicable license texts must be verified before distributing compiled firmware or bundling libraries. No compiled firmware or third-party library copies are supplied.

## Attribution and release boundaries

Associated publication: A. M. Wahid and H. Nambo, ICTIIA 2026, DOI 10.1109/ICTIIA70925.2026.11717113. Cite the paper for research attribution; its PDF is not distributed. Confirm precise project copyright holder and contributor notices, and any applicable institutional acknowledgments, before changing repository visibility. External APIs have separate terms. The owner has confirmed permission to open-source; this notice and the proposed MIT copyright line remain subject to final owner review.
