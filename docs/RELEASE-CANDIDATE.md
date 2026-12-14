# v1.0.0-rc.2 private release candidate

Status: PRIVATE, NOT AUTHORIZED FOR PUBLICATION.

Target: a source-only edition of the May 2026 ICTIIA research application. The exact paper evaluation commit is unverified. Do not distribute original datasets, unpublished protocols, compiled firmware, vendor directories or prebuilt frontend bundles.

## Verified baseline

- Application and dependency verification: runs 49286939598 and 49287538316.
- Firmware and browser run 49286939715: both jobs passed.
- Synthetic screenshot artifact 16751293633: eight reviewed images; two sessions, 120 environmental records, four events, zero biological measurements; no external browser requests.
- Publication audit run 49287144855: 13 reachable commits and 225 blobs; independent root, no detected blocking patterns. RC1 integrated audit 49297016153 passed with all eight screenshot hashes and receipt matching. Final PostgreSQL run 49297016169 passed all three jobs. Repeat the audit on RC2.

## Attribution and dependency evidence

See CONTRIBUTORS.md, CITATION.cff, LICENSE and THIRD_PARTY_NOTICES.md. The owner has confirmed permission to open-source; precise rights-holder language and scope remain for final owner confirmation. Private workflow 49296281988 passed screenshot preservation, installed web/firmware notice collection and CFF validation. See [license review receipt](evidence/RC-LICENSE-REVIEW-20261214.json) for exact evidence and unresolved items. RC2 replaces the unclear-license LCD library with LiquidCrystal_PCF8574 2.3.0 (BSD-3-Clause); exact upstream license retained. The updated install/compile gate must pass. No firmware or dependency binary redistribution. Three development-only exact historical notice gaps remain documented.

## Release boundary

No visibility change, public tag, public release, deployment or OpenAI application. A private candidate is not a public release. The source sketch has compiled, but physical sensors, LCD, TLS and least-privilege ingestion remain unverified. Only publish after owner approval, a new bounded audit covering all retained refs and accepted screenshots, and completion or explicit documentation of residual limitations.

## Preserved screenshots

All eight exact PNGs and original browser receipt are preserved under [screenshots](screenshots/README.md). The candidate is versioned as 1.0.0-rc.2 in CFF and CHANGELOG; no published tag or release has been created.

## Draft final release

See [v1.0.0 draft release notes](RELEASE-NOTES-v1.0.0.md) and [owner acceptance gates](OWNER-ACCEPTANCE.md). This is a release candidate, not a tagged release. The final tag/version metadata and any visibility change require a separately approved publication decision.
