# Owner acceptance — final source-only release

Status: OWNER ACCEPTED — PRIVATE, NOT PUBLISHED. On 2026-12-14 the owner explicitly approved all four acceptance requirements for v1.0.0 and requested that the repository remain private. The accepted and technically verified commit is `a0a37e35fd49218279cc99b1443453045995caae`.

## Rights and credit

Proposed copyright text (unchanged):
- Copyright (c) 2026 Plant BEP Dashboard contributors
- Copyright (c) Taylor Otwell (Laravel-derived portions)

Confirm the secured authorization covers MIT licensing of all retained original project contributions, including the historical software contributions by Gilang Dely Mukti and any applicable institutional rights. Confirm the collective copyright wording and software citation author list (Arif Mu'amar Wahid; Gilang Dely Mukti). Paper authors and acknowledgments remain separate; see CONTRIBUTORS.md and CITATION.cff. If a rights holder requires different wording, update only on evidence. Do not infer exclusive ownership from commit authorship.

## Distribution scope

Approve source-only distribution: original application and sketch, locked manifests, tests, documentation, generated synthetic screenshots and receipts. No original data, research history, private protocols, third-party installed dependencies, prebuilt bundles, or firmware images. The replacement LCD library is independently installed; exact BSD notice retained. All web package declarations are present; three dev-only exact historical root-notice gaps remain documented. Binary licensing review remains out of scope.

## Technical scope

All RC2 checks and the final metadata-commit CI and bounded audit passed. See evidence/V1.0.0-ACCEPTANCE-BASELINE.json and evidence/FINAL-FIRMWARE-20261214.json. Confirm manually that retained source/history and screenshots can be disclosed, and that obsolete historical deployment/device credentials have been reviewed and rotated/revoked where appropriate. No claim of original experiment reproduction or security certification. Generic ESP32 build only, no physical hardware, LCD, TLS, RLS or runtime heap verification. Explicitly accept these as documented limitations for a source-only release; defer real-device/binary releases until tested.

## Publication decision

The repository stays private. Owner approval of this checklist and explicit authorization to change visibility are distinct. The v1.0.0 metadata and evidence are prepared privately. No final tag, GitHub release or visibility change before explicit authorization. Do not claim external adoption or apply for Codex for Open Source until a genuine public release exists.

## Recorded owner decision — 2026-12-14

- [x] Secured permission covers MIT licensing of all retained contributor and institutional rights.
- [x] Existing copyright wording and contributor attribution approved.
- [x] Confidential material and obsolete deployment credentials reviewed, as attested by the owner.
- [x] Source-only scope and documented physical hardware and secure-ingestion limitations accepted.
- [ ] Separate authorization to make the repository public and publish the v1.0.0 release (not granted).

The owner stated: “I approve all four owner acceptance requirements for Plant BEP Dashboard v1.0.0. Record my acceptance in the repository and verify the final PostgreSQL workflow. Keep the repository private.”

Final metadata-commit verification [49299236967](https://github.com/arifmuamardev/plant-bep-dashboard/actions/runs/49299236967) passed all jobs, including PostgreSQL (3 tests, 41 assertions). Final bounded audit [49299236969](https://github.com/arifmuamardev/plant-bep-dashboard/actions/runs/49299236969) passed. See [machine-readable acceptance receipt](evidence/OWNER-ACCEPTANCE-20261214.json).

This records an owner attestation, not independent verification of title or credential revocation. Preserve the tested release branch at the accepted commit. Keep private; no tag or release until separately authorized.
