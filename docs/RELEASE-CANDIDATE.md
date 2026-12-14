# v1.0.0-rc.1 private release candidate

Status: PRIVATE, NOT AUTHORIZED FOR PUBLICATION.

Target: a source-only edition of the May 2026 ICTIIA research application. The exact paper evaluation commit is unverified. Do not distribute original datasets, unpublished protocols, compiled firmware, vendor directories or prebuilt frontend bundles.

## Verified baseline

- Application and dependency verification: runs 49286939598 and 49287538316.
- Firmware and browser run 49286939715: both jobs passed.
- Synthetic screenshot artifact 16751293633: eight reviewed images; two sessions, 120 environmental records, four events, zero biological measurements; no external browser requests.
- Publication audit run 49287144855: 13 reachable commits and 225 blobs; independent root, no detected blocking patterns. Repeat the audit after screenshot import.

## Attribution and dependency evidence

See CONTRIBUTORS.md, CITATION.cff, LICENSE and THIRD_PARTY_NOTICES.md. The owner has confirmed permission to open-source; precise rights-holder language and scope remain for final owner confirmation. Private workflow 49296281988 passed screenshot preservation, installed web/firmware notice collection and CFF validation. See [license review receipt](evidence/RC-LICENSE-REVIEW-20261214.json) for exact evidence and unresolved items. Source-only candidate; no firmware/library redistribution while LiquidCrystal I2C's license remains unknown.

## Release boundary

No visibility change, public tag, public release, deployment or OpenAI application. A private candidate is not a public release. The source sketch has compiled, but physical sensors, LCD, TLS and least-privilege ingestion remain unverified. Only publish after owner approval, a new bounded audit covering all retained refs and accepted screenshots, and completion or explicit documentation of residual limitations.

## Preserved screenshots

All eight exact PNGs and original browser receipt are preserved under [screenshots](screenshots/README.md). The candidate is versioned as 1.0.0-rc.1 in CFF and CHANGELOG; no published tag or release has been created.
