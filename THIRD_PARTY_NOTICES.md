# Third-party notices — release candidate

This project is derived in part from the MIT-licensed Laravel application skeleton and uses Laravel Framework (Copyright (c) Taylor Otwell). Original Laravel-derived material retains its applicable MIT terms. See https://github.com/laravel/framework/blob/12.x/LICENSE.md and https://github.com/laravel/laravel/tree/12.x.

The proposed project license covers original project code only; it does not relicense third-party code, libraries, external services, or the associated paper. Dependency code is not vendored in this source-only release. Retain applicable copyright, license, attribution and NOTICE files when installing or redistributing dependencies or bundles.

## Lockfile inventory

The updated locks enumerate 126 Composer and 153 npm package entries (including optional platform and development packages). Composer declarations: MIT (92), BSD-3-Clause (31), alternative BSD/GPL (2), Apache-2.0 (1). npm declarations: MIT (127), ISC (7), Apache-2.0 (4), CC-BY-4.0 (1), MPL-2.0 (12), BSD-3-Clause (1), Unlicense (1). All entries have declared licenses. Nette schema and utils offer the New BSD option: https://nette.org/en/license. The MPL-2.0 packages introduced in the updated build toolchain require review of covered-file obligations before redistributing bundles or binaries. Dependencies are installed separately, not vendored. The exact installed notices and any redistribution obligations remain to be verified; metadata alone is not a compliance certification.

## Firmware and hardware libraries

The ESP32 sketch is source-only. It uses the ESP32 Arduino core and WiFiManager (tzapu), LiquidCrystal_PCF8574 2.3.0 (Matthias Hertel, BSD-3-Clause), RTClib and DHT sensor library and Adafruit Unified Sensor (Adafruit), BH1750 (Christopher Laws), ArduinoJson (Benoit Blanchon). These are independently installed libraries; exact package identities, versions and applicable license texts must be verified before distributing compiled firmware or bundling libraries. No compiled firmware or third-party library copies are supplied.

## Attribution and release boundaries

Associated publication: A. M. Wahid and H. Nambo, ICTIIA 2026, DOI 10.1109/ICTIIA70925.2026.11717113. Cite the paper for research attribution; its PDF is not distributed. Confirm precise project copyright holder and contributor notices, and any applicable institutional acknowledgments, before changing repository visibility. External APIs have separate terms. The owner has confirmed permission to open-source and approved the MIT scope, copyright wording and attribution on 2026-12-14. See docs/OWNER-ACCEPTANCE.md.

Chart.js 4.6.3 and chartjs-plugin-annotation 3.1.0 are MIT-licensed and now loaded through the locked local frontend build, rather than historical CDN scripts. See https://github.com/chartjs/Chart.js and https://github.com/chartjs/chartjs-plugin-annotation; retain their applicable license notices when redistributing built assets.

## Source-only release license review

The exact locked Nette schema and utils source notices offer the BSD option (selected for this distribution):
- https://github.com/nette/schema/blob/af9fa8a86bfca9b02b10346220db26e62ef942ec/license.md
- https://github.com/nette/utils/blob/6bf24518accf32cf845bca305e0b92078700fd01/license.md

The exact phpoption/phpoption source notice is Apache-2.0: https://github.com/schmittjoh/php-option/blob/67b192b6a42ec03944b972d6e633ddec78ad2c6d/LICENSE. Retain its applicable notices. All 12 MPL-2.0 Lightning CSS package entries are development dependencies (including optional platform binaries); caniuse-lite's CC-BY-4.0 declaration is also a development dependency. These packages are not vendored or redistributed in this source-only candidate. Verify and preserve applicable notices before any binary or prebuilt asset distribution. The private RC workflow collects exact installed notice files and records uninstalled optional variants and any missing root notice, rather than treating lockfile declarations as proof of compliance.

See [CONTRIBUTORS.md](CONTRIBUTORS.md) for manuscript acknowledgments and historical source contribution credit. The owner approved the existing copyright wording on 2026-12-14.

## Installed-license and source review (2026-12-14)

Private workflow [49296281988](https://github.com/arifmuamardev/plant-bep-dashboard/actions/runs/49296281988) passed all three jobs. CFF validation passed. The web inventory covers 279 lock entries (254 installed; 25 optional entries for other platforms); 248 notice files were collected and their hashes verified. Seven installed packages lack a root notice: Pusher (MIT attribution in exact locked README), Alpine (MIT in exact upstream tag), two Rolldown binary packages (MIT project license at v1.4.0), and agent-base, dlv and https-proxy-agent (MIT declarations, exact historical notice retrieval unresolved; development dependencies). No installed dependency contents are included in the release. See the permanent [license review receipt](docs/evidence/RC-LICENSE-REVIEW-20261214.json).

Nine exact firmware entries were installed; seven notice files were collected and verified. Adafruit BusIO, ArduinoJson, BH1750, DHT, RTClib and WiFiManager carry MIT notices; Adafruit Unified Sensor carries Apache-2.0. The exact ESP32 core tag supplies LGPL-2.1 text; separate components may have additional terms. The pinned LiquidCrystal I2C 1.1.2 library has **unknown license** in the [Arduino catalog](https://docs.arduino.cc/libraries/liquidcrystal-i2c/); neither the installed package nor the reviewed [tagged source](https://github.com/johnrickman/LiquidCrystal_I2C/tree/1.1.2) provides a clear license grant. Do not redistribute that library or compiled firmware until its rights are resolved or a verified replacement is adopted. Source-only release of our independently authored sketch is the proposed boundary, not a legal certification. Final contributor/rightsholder authorization remains an owner acceptance gate.

## RC2 — replacement LCD dependency

The previously ambiguous LiquidCrystal I2C 1.1.2 dependency described in the historical review above is removed from the active sketch and pinned installation workflow. The replacement, LiquidCrystal_PCF8574 2.3.0, carries a [BSD-3-Clause license at the exact release tag](https://github.com/mathertel/LiquidCrystal_PCF8574/blob/2.3.0/LICENSE), preserved in [docs/licenses](docs/licenses/LiquidCrystal_PCF8574-2.3.0-LICENSE.txt). Its header documents a 2019 rewrite and [upstream issue #4](https://github.com/mathertel/LiquidCrystal_PCF8574/issues/4) records the maintainer's reimplementation; earlier licensing history has been considered, not ignored. The current library declares all architectures. CI checks the exact installed replacement license and absence of the retired library. Physical compatibility remains a separate gate. The old library is neither installed by current CI nor redistributed. Other firmware component licenses, including ESP32 LGPL obligations, still apply to any future compiled distribution. The three unresolved dev-only historical notice gaps remain recorded; this source-only candidate does not redistribute those dependencies.

The final RC2 compile and installed LCD notice gate passed in run 49297775991. The firmware license inventory contains nine installed entries and eight notice files, all independently hash-verified; the ESP32 core root notice is absent from its installed package and the upstream exact-tag LGPL-2.1 text remains the evidence for that component. See [FINAL-FIRMWARE-20261214.json](docs/evidence/FINAL-FIRMWARE-20261214.json). The old LCD issue is resolved for the active source build, not a clearance for binary distribution. The owner has confirmed the required project rights scope for MIT source-only licensing. Public release authorization remains separate and has not been granted.

Owner acceptance is recorded in [docs/OWNER-ACCEPTANCE.md](docs/OWNER-ACCEPTANCE.md). Historical review notes above reflect the earlier candidate state. No independently installed dependencies, compiled firmware or prebuilt bundles are distributed; the documented license limitations remain applicable.
