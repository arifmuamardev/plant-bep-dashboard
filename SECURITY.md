# Security policy

This research software is not security-certified. Use a disposable database for testing and do not connect a demo or CI to a live research database.

Report suspected vulnerabilities privately to the maintainer through GitHub private vulnerability reporting when enabled. Do not post secrets, private data or exploit details in public issues. If private reporting is unavailable, contact the maintainer privately.

AI, weather and WebSockets are opt-in; Telegram requires separately configured credentials. Keep database credentials and firmware device configuration outside Git, use TLS certificate verification, and configure the smallest necessary database privileges. Use a unique administrator password, keep dependencies current, and protect any deployment with appropriate authentication, HTTPS and network controls.

Security maintenance focuses on the latest supported source release. No support or response-time guarantee is made.
