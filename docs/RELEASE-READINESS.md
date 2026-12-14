# ICTIIA open-source release gates

Status: PRIVATE SOURCE CANDIDATE — NOT APPROVED FOR PUBLICATION.

Derived from the May 2026 implementation associated with ICTIIA 2026 (DOI 10.1109/ICTIIA70925.2026.11717113); exact evaluation commit remains unverified. This is a separate research-software edition, not a byte-identical reproduction of the historical experiment. The original data and internal history must not be included.

## Source preparation

- Excluded the original evaluation exports, private configuration, default accounts and personal test/seed fixtures.
- Replaced private paths and protocol names, made AI and weather opt-in, required TLS verification in firmware, changed telemetry channels to authenticated channels, rate-limited login and escaped selected client-side rendering.
- Historical TF6S source-only audit: 183 files, zero blocking regex findings and 37 review findings. The reported findings were triaged; residual location/protocol fixtures generalized, weather made opt-in, and service URLs retained for optional integrations and mocks. Re-audit the modified tree.
- Draft MIT license, citation metadata, third-party notices, security and contribution guidance staged for owner review.

## Current gate summary — v1.0.0 owner acceptance

- [x] Independent source import and reachable-history checks; no original research Git ancestry or detected blocking patterns.
- [x] Application, dependency audit, PostgreSQL, interactive administrator provisioning and synthetic Chromium acceptance on RC2 (49297776112, 49297775991).
- [x] Local chart libraries and denial of non-loopback browser requests; preserve eight exact reviewed screenshots and original receipt.
- [x] Replace ambiguous LCD dependency and verify exact installed BSD-3-Clause license, compile result and resource use.
- [x] Document contribution history, institutional acknowledgment and source-only dependency license review; unresolved development-only notice gaps and binary-distribution restrictions explicitly recorded.
- [x] Prepare final v1.0.0 version metadata, draft notes and evidence for owner acceptance.
- [x] Final metadata-commit audit and verification passed (49299236967, 49299236969), including PostgreSQL 3 tests / 41 assertions.
- [x] Owner confirms MIT scope, collective copyright wording, disclosure/manual confidentiality review and historical credential review (owner attestation, 2026-12-14).
- [x] Owner accepts source-only scope and documented hardware/TLS/ingestion limitations.
- [ ] Explicitly authorize publication; only then create the final release and change visibility as requested. No application to Codex for Open Source before a genuine public release.

Historical milestone notes below are retained for traceability and do not override this current summary.

## Firmware and browser verification — run 49261897819

Both jobs passed on the private candidate. ESP32 generic target compiled: 1,234,568 of 1,310,720 bytes program storage (94%) and 51,936 of 327,680 bytes static dynamic memory (15%). LiquidCrystal I2C declares AVR compatibility only; physical LCD/device, TLS and RLS remain unverified. Chromium verified authentication, charts, two synthetic sessions (120 environmental rows, four events, zero biological readings), exports and logout; no page errors or HTTP 5xx responses were reported. The eight screenshots were visually reviewed: desktop dashboard and experiment detail render useful data, comparison was empty, and the 390px mobile capture expanded to 941px due to overflow and an offscreen copilot drawer. Desktop experiment list also exceeded viewport by 24px. Responsive navigation, disabled-AI visibility and actual comparison selection were subsequently addressed in source and tests; new evidence required before acceptance. No screenshot from this run is yet a final release screenshot.

## Revised browser and local chart integration — 2026-12-14

Run 49280642493: firmware compilation passed; six browser screenshots captured and visually reviewed. The desktop experiment list fits the 1440px viewport and disabled AI controls are absent. The new two-trial comparison gate timed out; inspection identified reversed signed Carbon duration and elapsed-second differences in compareData. The controller now computes forward differences, preserves null environmental values, and the regression test asserts 3600-second sessions and positive 1800-second sample offsets. Browser verification additionally requires 60 finite points in each synthetic trial and exact 0..3540-second offsets. Mobile verification was not reached in that run.

Run 49280849817: npm lock generation, strict advisory check (zero reported vulnerabilities) and Vite build passed. The verified local Chart.js 4.6.3 and annotation 3.1.0 files are integrated without the temporary write-enabled maintenance workflow. The browser gate now rejects non-loopback requests. Integrated browser and full CI retesting remain required. These changes do not establish physical device, TLS or ingestion acceptance.

## Repeatable final audit

A read-only publication audit checks all reachable commits in the fetched refs, verifies the independent initial root, scans unique blobs for bounded credential/path patterns, flags unexpected binary or private-data paths, confirms required release documentation and dependency-license declarations, and checks that historical chart CDN scripts are absent from the current tree. It does not print matched secret values and cannot certify unreachable Git objects, manual privacy review or redistribution rights. The CI receipt must pass and be reviewed before publication.

## Integrated browser acceptance and publication audit

Run 49286939715 (application commit 05571b6) passed actual Chromium verification with 120 synthetic environmental records, two sessions, four stimulus events and no biological measurements. Both trials display 60 finite temperature points with positive aligned offsets. All eight screenshots were visually reviewed; the comparison displays two distinct curves, and the mobile screenshot is exactly 390px wide with responsive navigation and disabled AI controls. No page errors, HTTP 5xx responses or blocked non-loopback browser requests were recorded. Local charts work without historical CDN requests. The artifact is private: https://github.com/arifmuamardev/plant-bep-dashboard/actions/runs/49286939715/artifacts/16751293633. Some historical UI labels still mix Indonesian and English. No actual hardware or public deployment acceptance is claimed.

Publication audit run 49287144855 passed on 6d39428: 13 reachable commits across three branches, 225 unique blobs scanned, zero blocking patterns, zero unexpected binaries, required documents present, zero historical chart CDN references in the current tree and all 279 lockfile entries have license declarations. The audit does not certify all secrets/PII, unreachable objects, or redistribution rights. Receipt: https://github.com/arifmuamardev/plant-bep-dashboard/actions/runs/49287144855/artifacts/16749184964.

Final manual release gates remain: confirm copyright/attribution, review exact license notices, hardware/TLS/ingestion limitations, review and retain approved screenshots for the README, and obtain explicit owner approval before changing visibility. The repository remains private.

## v1.0.0-rc.1 preparation

Firmware rerun 49286939715 completed successfully. Historical attribution verified against the camera-ready manuscript and the 34 commits reachable from the May source snapshot; contributors and acknowledgment credit recorded separately from the paper authors and legal copyright. The exact Nette BSD alternatives and phpoption Apache license texts were checked at their locked source commits. The updated npm MPL and CC-BY entries are development dependencies. The private RC workflow captures installed notice evidence and validates CFF. The eight approved screenshots have pinned content hashes in docs/screenshots/manifest.json; import verifies the bytes and original receipt. The new bounded audit allows only these exact reviewed PNG bytes at their fixed paths and still flags other binaries. Source-only candidate; final owner wording and permission scope, notice review, and publication decision remain open.

## RC evidence collection

Workflow 49296281988 passed all three jobs. The eight approved screenshot bytes and original passing receipt are preserved; CFF schema validation passed. Installed license evidence (248 web notice files and seven firmware notice files) was reviewed with zero notice-file hash mismatches. Exact license review found an unknown license for independently installed LiquidCrystal I2C 1.1.2 and three development dependencies with exact historical notices still unresolved. No bundled libraries or compiled firmware are authorized for release. See docs/evidence/RC-LICENSE-REVIEW-20261214.json. Final copyright wording and permission scope need owner confirmation. Re-run the publication audit against the integrated candidate before any visibility decision.

## RC2 final source-only preparation

Run 49297016169 completed all three jobs successfully, including PostgreSQL installation and evaluation. Replace the ambiguous LCD dependency with the exact BSD-3-Clause LiquidCrystal_PCF8574 2.3.0 release. Preserve the 0x27 / 20x4 display and existing Wire bus; check the installed license bytes and absence of the former dependency in CI. Add regression coverage for interactive administrator provisioning and reject noninteractive or invalid input. The remaining gates are summarized in docs/OWNER-ACCEPTANCE.md; draft final release notes do not authorize publication. Re-run CI and the bounded audit before pinning RC2.

## Final RC2 evidence and v1.0.0 preparation

All RC2 verification jobs passed, including 98 PHP tests (335 assertions), 3 PostgreSQL tests (41 assertions), installed replacement LCD license, firmware compile, browser and bounded publication audit. The audit scanned 18 reachable commits and 271 unique blobs without detected blockers. The compile and installed notice artifacts were independently checked; see [final firmware receipt](evidence/FINAL-FIRMWARE-20261214.json) and [acceptance baseline](evidence/V1.0.0-ACCEPTANCE-BASELINE.json). Final version metadata and documents are prepared without changing runtime code. Repeat verification on this metadata commit. No public release or tag, no production deployment, and no owner acceptance is inferred.

## Owner acceptance recorded — 2026-12-14

Final version commit `a0a37e35fd49218279cc99b1443453045995caae` passed release workflow 49299236967 and bounded publication audit 49299236969. All four owner confirmations recorded in [OWNER-ACCEPTANCE.md](OWNER-ACCEPTANCE.md) and [owner acceptance receipt](evidence/OWNER-ACCEPTANCE-20261214.json). No runtime or dependency changes are included in this acceptance record. The accepted release branch remains pinned to the tested commit. Public publication is explicitly not authorized; the repository must remain private. Historical notes above describe earlier states, not outstanding technical blockers.
