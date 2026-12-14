# v1.0.0 — private source-release acceptance candidate

Status: OWNER ACCEPTED; PRIVATE, NOT PUBLISHED.

The candidate is an independent source-only edition of the May 2026 ICTIIA application. The exact paper evaluation commit remains unverified. The last runtime change is verified RC2 commit `1e25059deb1eaeb614beff0d38e584874372c9ba`. Final version metadata and evidence are prepared on its descendant; no runtime or locked dependency changes are included in this preparation.

## Verified baseline

| Gate | Evidence |
|---|---|
| PHP / frontend / dependency audits / PostgreSQL | [49297776112](https://github.com/arifmuamardev/plant-bep-dashboard/actions/runs/49297776112): all passed; 98 PHP tests, 335 assertions, 1 intended skip; 3 PostgreSQL tests, 41 assertions |
| Firmware and Chromium | [49297775991](https://github.com/arifmuamardev/plant-bep-dashboard/actions/runs/49297775991): both passed |
| LCD license | LiquidCrystal_PCF8574 2.3.0 exact installed BSD-3-Clause notice verified; old ambiguous library absent |
| Firmware resource use | 1,234,636 / 1,310,720 program bytes; 51,952 / 327,680 static RAM bytes |
| RC2 history audit | [49297776071](https://github.com/arifmuamardev/plant-bep-dashboard/actions/runs/49297776071): 18 reachable commits, 271 unique blobs, zero detected blocking patterns |
| Screenshots | Eight exact reviewed PNGs and original passing receipt, pinned by manifest; repeated browser run passed |
| Attribution / licensing | CONTRIBUTORS.md, LICENSE, CITATION.cff, THIRD_PARTY_NOTICES.md; exact source-only evidence with residual limitations |

See [acceptance baseline](evidence/V1.0.0-ACCEPTANCE-BASELINE.json), [firmware receipt](evidence/FINAL-FIRMWARE-20261214.json), [release notes](RELEASE-NOTES-v1.0.0.md), and [owner acceptance](OWNER-ACCEPTANCE.md). The final metadata-commit audit and standard verification passed on `a0a37e35fd49218279cc99b1443453045995caae`: runs 49299236969 and 49299236967. PostgreSQL passed 3 tests / 41 assertions. Evidence records the exact tested commits; it is not a complete privacy or legal certification.

## Distribution and approval

Source only. No original sensor records, private protocols, deployment configuration, vendor code, compiled firmware, prebuilt bundles, or publisher PDF. Physical LCD and sensors, runtime heap, TLS and least-privilege ingestion remain unverified. Three dev-only exact historical notice gaps remain documented. The owner confirmed all four acceptance requirements on 2026-12-14. See [owner attestation](evidence/OWNER-ACCEPTANCE-20261214.json). The release branch remains at the accepted, tested commit; the main branch records the approval separately. Public publication is not authorized. No tag, release, visibility change, production deployment or Codex application has been performed.
