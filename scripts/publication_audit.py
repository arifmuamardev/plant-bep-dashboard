#!/usr/bin/env python3
"""Bounded check of the checked-out source and its fetched HEAD ancestry."""
import hashlib
import json
import os
from pathlib import Path, PurePosixPath
import re
import subprocess
import struct

def git(*args):
    return subprocess.check_output(["git", *args])

root = Path(git("rev-parse", "--show-toplevel").decode().strip())
os.chdir(root)
manifest = json.loads((root / "docs/screenshots/manifest.json").read_text())
approved = {x["path"]: x for x in manifest["screenshots"]}
approved[manifest["receipt"]["path"]] = manifest["receipt"]
forbidden_names = {"device_config.h", "UserSeeder.php", "OWNER-" + "ACCEPTANCE.md", "RELEASE-" + "CANDIDATE.md", "RELEASE-" + "READINESS.md"}
forbidden_suffixes = {".csv", ".pdf", ".sqlite", ".db", ".key", ".pem", ".xlsx", ".zip", ".bin", ".elf", ".hex", ".uf2", ".a", ".o"}
forbidden_prefixes = ("research/", "files/", "vendor/", "node_modules/", "public/build/", "docs/" + "evidence/")
patterns = {
    "jwt_like": r"eyJ[A-Za-z0-9_-]{15,}\.[A-Za-z0-9_-]{15,}\.[A-Za-z0-9_-]{15,}",
    "private_key": r"-----BEGIN (?:[A-Z0-9 ]+ )?PRIVATE KEY-----",
    "github_token": r"\b(?:gh[pousr]_[A-Za-z0-9_-]{25,}|github_pat_[A-Za-z0-9_]{35,})\b",
    "provider_key": r"\b(?:AKIA[A-Z0-9]{16}|ASIA[A-Z0-9]{16}|AIza[A-Za-z0-9_-]{35}|sk-(?:proj-)?[A-Za-z0-9_-]{30,})\b",
    "personal_path": r"/(?:Users|home)/[A-Za-z0-9_.-]+/(?:Documents|Desktop|research|apps)/",
    "project_specific_supabase": r"https?://[a-z0-9]{15,}\.supabase\.co",
    "internal_attestation": "attestation_" + "verbatim|I approve all " + "four owner acceptance",
}
compiled = {k: re.compile(v) for k, v in patterns.items()}
findings, seen = [], set()
commits = git("rev-list", "HEAD").decode().splitlines()
for commit in commits:
    for item in git("ls-tree", "-r", "-z", commit).split(b"\0"):
        if not item:
            continue
        meta, raw = item.split(b"\t", 1)
        mode, kind, sha = meta.decode().split()
        path = raw.decode()
        p = PurePosixPath(path)
        if (sha, path) in seen:
            continue
        seen.add((sha, path))
        if kind != "blob" or mode not in {"100644", "100755"}:
            findings.append({"path": path, "category": "unexpected_git_entry"})
            continue
        if (path.startswith(forbidden_prefixes) or p.name in forbidden_names or p.suffix.lower() in forbidden_suffixes
                or (p.name.startswith(".env") and p.name != ".env.example")):
            findings.append({"path": path, "category": "excluded_path"})
        data = git("cat-file", "blob", sha)
        if path in approved:
            if hashlib.sha256(data).hexdigest() != approved[path]["sha256"]:
                findings.append({"path": path, "category": "evidence_hash_mismatch"})
            if p.suffix == ".png" and (data[:8] != b"\x89PNG\r\n\x1a\n" or struct.unpack(">II", data[16:24]) != (approved[path]["width"], approved[path]["height"])):
                findings.append({"path": path, "category": "png_dimensions_mismatch"})
            continue
        try:
            text = data.decode("utf-8")
            if "\0" in text:
                raise UnicodeError("binary")
        except UnicodeError:
            findings.append({"path": path, "category": "unexpected_binary"})
            continue
        for line, value in enumerate(text.splitlines(), 1):
            for name, rule in compiled.items():
                if rule.search(value):
                    findings.append({"path": path, "line": line, "category": name})

for path, entry in approved.items():
    if not (root / path).is_file() or hashlib.sha256((root / path).read_bytes()).hexdigest() != entry["sha256"]:
        findings.append({"path": path, "category": "missing_or_changed_evidence"})
required = ["README.md", "LICENSE", "CITATION.cff", "CONTRIBUTORS.md", "CONTRIBUTING.md", "SECURITY.md", "THIRD_PARTY_NOTICES.md", "CHANGELOG.md", "docs/DEMO.md", "docs/FIRMWARE.md", "docs/VERIFICATION.md", "docs/RELEASE-NOTES-v1.0.0.md"]
for path in required:
    if not (root / path).is_file():
        findings.append({"path": path, "category": "missing_document"})
composer = json.loads((root / "composer.lock").read_text())
npm = json.loads((root / "package-lock.json").read_text())
php = composer["packages"] + composer["packages-dev"]
node = [v for k, v in npm["packages"].items() if k]
if any(not p.get("license") for p in php + node):
    findings.append({"category": "missing_declared_license"})
for path in (root / "resources").rglob("*"):
    if path.is_file() and path.suffix in {".php", ".js", ".css"} and re.search(r"https?://(?:cdn\.jsdelivr\.net|unpkg\.com|cdnjs\.cloudflare\.com)/.*(?:chart\.js|chartjs-plugin-annotation)", path.read_text()):
        findings.append({"path": str(path.relative_to(root)), "category": "external_chart_asset"})
result = {
    "status": "PASS_BOUNDED_SOURCE_CONTENT" if not findings else "REVIEW_REQUIRED",
    "commit": git("rev-parse", "HEAD").decode().strip(),
    "tree": git("rev-parse", "HEAD^{tree}").decode().strip(),
    "fetched_head_ancestry_commits": len(commits),
    "shallow_checkout": git("rev-parse", "--is-shallow-repository").decode().strip() == "true",
    "unique_path_blob_pairs": len(seen),
    "composer_entries": len(php),
    "npm_entries": len(node),
    "reviewed_screenshots": len(manifest["screenshots"]),
    "findings": findings,
    "limitations": ["Only checked-out content and fetched HEAD ancestry are checked; this is not a full repository or security audit.", "No matched credential values are emitted.", "No physical hardware, TLS, ingestion or legal certification."]
}
output = Path(os.environ.get("RUNNER_TEMP", "/tmp")) / "source-content-audit.json"
output.write_text(json.dumps(result, indent=2) + "\n")
print(json.dumps(result, indent=2))
raise SystemExit(0 if not findings else 1)
