# Security policy (release candidate)

This source is not yet a security-certified release. Use a disposable database for testing and do not connect a demo or CI to a live research database.

Report suspected vulnerabilities privately to the repository maintainer; do not put secrets, private data, or exploit details in public issues. Enable GitHub private vulnerability reporting before the public release.

AI, weather and WebSockets are opt-in; Telegram requires separately configured credentials. Keep database credentials and firmware device configuration outside Git, use TLS certificate verification, and configure the smallest necessary database privileges. Use a unique administrator password, keep dependencies current, and protect any deployment with appropriate authentication, HTTPS and network controls.

Only supported release versions will receive security maintenance once a public release exists. No support or response-time guarantee is made during preparation.
