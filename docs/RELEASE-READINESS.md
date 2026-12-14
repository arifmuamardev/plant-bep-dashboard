# ICTIIA open-source release gates

Status: PRIVATE SOURCE CANDIDATE — NOT APPROVED FOR PUBLICATION.

Derived from the May 2026 implementation associated with ICTIIA 2026 (DOI 10.1109/ICTIIA70925.2026.11717113); exact evaluation commit remains unverified. This is a separate research-software edition, not a byte-identical reproduction of the historical experiment. The original data and internal history must not be included.

## Source preparation

- Excluded the original evaluation exports, private configuration, default accounts and personal test/seed fixtures.
- Replaced private paths and protocol names, made AI and weather opt-in, required TLS verification in firmware, changed telemetry channels to authenticated channels, rate-limited login and escaped selected client-side rendering.
- Historical TF6S source-only audit: 183 files, zero blocking regex findings and 37 review findings. The reported findings were triaged; residual location/protocol fixtures generalized, weather made opt-in, and service URLs retained for optional integrations and mocks. Re-audit the modified tree.
- Draft MIT license, citation metadata, third-party notices, security and contribution guidance staged for owner review.

## Remaining gates

- [x] Verified independent source import: 187 files, two independent commits, no historical research Git ancestry; revised source audit found zero blocking regex patterns and nine expected external-service references.
- [ ] Repeat scan and manual confidentiality review on final release tree, branches and history.
- [ ] Verify exact dependency license text/notices and firmware library identities; confirm project copyright and contributor/institutional acknowledgments.
- [x] Baseline CI: PHP lint, frontend build, 97 PHP tests / 302 assertions (one PostgreSQL-only skip); isolated PostgreSQL migration and 2 installation/evaluation tests / 16 assertions.
- [x] Dependency remediation branch: strict Composer and npm advisory audits reported zero vulnerabilities; Vite 8 build and the same PHP tests passed. Verified locks imported without the temporary write-enabled workflow.
- [ ] Re-run all CI on integrated main, including PostgreSQL with updated locks. Verify interactive administrator provisioning, manual browser/security acceptance, and final dependency notices.
- [ ] Compile firmware and verify TLS and least-privilege ingestion access using a disposable project; never connect tests to production.
- [ ] Verify historical credential rotation/revocation where appropriate outside this release.
- [ ] Finalize documentation, demonstration and release metadata. Make public only after owner review and acceptance.
- [ ] Publish a versioned release and apply for Codex for Open Source using verified evidence, without unsupported adoption claims.
