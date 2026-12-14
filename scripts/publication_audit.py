#!/usr/bin/env python3
"""Bounded publication audit of fetched Git refs; never print matching values."""
import hashlib
import json
import os
import pathlib
import re
import subprocess
from collections import Counter

EXPECTED_ROOT = "039a82311a7f2429f94733eb3ca2c486ce8c4362"

def git(*args):
    return subprocess.check_output(["git", *args])

root = pathlib.Path(git("rev-parse", "--show-toplevel").decode().strip())
os.chdir(root)
commits = git("rev-list", "--all").decode().splitlines()
roots = git("rev-list", "--max-parents=0", "--all").decode().splitlines()
refs = git("for-each-ref", "--format=%(refname) %(objectname)", "refs/heads", "refs/remotes", "refs/tags").decode().splitlines()
checks = []
findings = []
seen = set()
blob_paths = {}
patterns = {
    "jwt_like": r"eyJ[A-Za-z0-9_-]{15,}\.[A-Za-z0-9_-]{15,}\.[A-Za-z0-9_-]{15,}",
    "private_key": r"-----BEGIN (?:[A-Z0-9 ]+ )?PRIVATE KEY-----",
    "github_token": r"\b(?:gh[pousr]_[A-Za-z0-9]{30,}|github_pat_[A-Za-z0-9_]{40,})\b",
    "aws_access_key": r"\b(?:AKIA|ASIA)[A-Z0-9]{16}\b",
    "provider_key": r"\b(?:sk-(?:proj-)?[A-Za-z0-9_-]{30,}|AIza[A-Za-z0-9_-]{35})\b",
    "private_home_path": r"/(?:Users|home)/arifmuamar(?:/|\b)",
    "project_specific_supabase_host": r"https?://[a-z0-9]{15,}\.supabase\.co",
}
compiled = {name: re.compile(pat) for name, pat in patterns.items()}
# The checked-out audit source contains only rules, not actual matching secrets.
def record(category, path, sha, line=None):
    key = (category, path, sha, line)
    if key not in seen:
        seen.add(key)
        findings.append(dict(category=category, path=path, blob=sha, line=line))

for commit in commits:
    for entry in git("ls-tree", "-r", "-z", "--full-tree", commit).split(b"\0"):
        if not entry:
            continue
        meta, rawpath = entry.split(b"\t", 1)
        mode, kind, sha = meta.decode().split()
        path = rawpath.decode("utf-8", errors="strict")
        p = pathlib.PurePosixPath(path)
        if kind != "blob" or mode not in ("100644", "100755"):
            record("unexpected_git_entry", path, sha)
            continue
        if (path.startswith(("research/", "files/", "vendor/", "node_modules/", "public/build/"))
            or p.suffix.lower() in {".csv", ".pdf", ".sqlite", ".db", ".key", ".pem", ".xlsx", ".zip", ".bin", ".elf", ".hex", ".uf2", ".a", ".o"}
            or p.name in {"UserSeeder.php", "device_config.h"}
            or (p.name.startswith(".env") and p.name != ".env.example")):
            record("excluded_path", path, sha)
        blob_paths.setdefault(sha, set()).add(path)

approved_manifest = json.loads((root / 'docs/screenshots/manifest.json').read_text())
approved_pngs = {e['path']: e for e in approved_manifest['screenshots']}
approved_binary = []
binary = []
for sha, paths in blob_paths.items():
    data = git("cat-file", "blob", sha)
    try:
        source = data.decode("utf-8")
        if "\0" in source:
            raise UnicodeError("binary")
    except UnicodeError:
        matches = [approved_pngs.get(p) for p in paths]
        if matches and all(e is not None and e['bytes'] == len(data) and e['sha256'] == hashlib.sha256(data).hexdigest() for e in matches) and data[:8] == b'\x89PNG\r\n\x1a\n':
            approved_binary.append({'paths': sorted(paths), 'sha256': hashlib.sha256(data).hexdigest()})
        else:
            binary.append({"blob": sha, "paths": sorted(paths), "bytes": len(data)})
        continue
    for number, line in enumerate(source.splitlines(), 1):
        for name, pat in compiled.items():
            if pat.search(line):
                for path in paths:
                    record(name, path, sha, number)

required = ["README.md", "LICENSE", "CITATION.cff", "THIRD_PARTY_NOTICES.md",
            "SECURITY.md", "CONTRIBUTING.md", "docs/DEMO.md", "docs/FIRMWARE.md",
            "CONTRIBUTORS.md", "CHANGELOG.md", "docs/RELEASE-CANDIDATE.md", "docs/screenshots/README.md"]
missing_docs = [p for p in required if not (root / p).is_file()]
composer = json.loads((root / "composer.lock").read_text())
npm = json.loads((root / "package-lock.json").read_text())
php = composer.get("packages", []) + composer.get("packages-dev", [])
node = [dict(name=k, **v) for k, v in npm.get("packages", {}).items() if k]
def inventory(entries):
    return {
        "entries": len(entries),
        "licenses": dict(Counter(
            " / ".join(x["license"]) if isinstance(x.get("license"), list)
            else x.get("license") or "MISSING" for x in entries)),
        "missing_license": [x["name"] for x in entries if not x.get("license")],
    }
php_inv, npm_inv = inventory(php), inventory(node)
external_chart = []
for p in (root / "resources").rglob("*"):
    if p.is_file() and p.suffix in {".php", ".js", ".css"}:
        for number, line in enumerate(p.read_text().splitlines(), 1):
            if re.search(r"https?://(?:cdn\.jsdelivr\.net|unpkg\.com|cdnjs\.cloudflare\.com)/.*(?:chart\.js|chartjs-plugin-annotation)", line):
                external_chart.append({"path": str(p.relative_to(root)), "line": number})
# Record final-tree integrity without emitting file contents.
archive = git("archive", "--format=tar", "HEAD")
result = {
    "status": "PASS_BOUNDED_AUDIT",
    "commit": git("rev-parse", "HEAD").decode().strip(),
    "tree": git("rev-parse", "HEAD^{tree}").decode().strip(),
    "archive_sha256": hashlib.sha256(archive).hexdigest(),
    "refs": refs,
    "reachable_commits": len(commits),
    "roots": roots,
    "expected_independent_root": EXPECTED_ROOT,
    "unique_blobs_scanned": len(blob_paths),
    "blocking_findings": findings,
    "binary_requires_review": binary,
    "approved_synthetic_pngs": approved_binary,
    "missing_or_changed_reviewed_screenshots": [p for p, e in approved_pngs.items() if not (root / p).is_file() or hashlib.sha256((root / p).read_bytes()).hexdigest() != e["sha256"]],
    "reviewed_browser_receipt_match": (root / approved_manifest["receipt"]["path"]).is_file() and hashlib.sha256((root / approved_manifest["receipt"]["path"]).read_bytes()).hexdigest() == approved_manifest["receipt"]["sha256"],
    "missing_release_documents": missing_docs,
    "dependency_license_inventory": {"composer": php_inv, "npm": npm_inv},
    "historical_cdn_chart_references_in_current_tree": external_chart,
    "limitations": [
        "Only refs fetched into this checkout are inspected; not deleted/unreachable GitHub objects, private forks or historical Actions artifacts.",
        "Pattern scan is not a complete secret or privacy audit; manual review remains required.",
        "License declarations are not confirmation of rights-holder attribution or full redistribution compliance.",
        "Physical device, live TLS and least-privilege ingestion are not tested here."
    ],
}
if (set(roots) != {EXPECTED_ROOT} or findings or binary or missing_docs
    or php_inv["missing_license"] or npm_inv["missing_license"] or external_chart
    or result["missing_or_changed_reviewed_screenshots"] or not result["reviewed_browser_receipt_match"]):
    result["status"] = "REVIEW_REQUIRED"
out = pathlib.Path(os.environ.get("RUNNER_TEMP", "/tmp")) / "publication-audit.json"
out.write_text(json.dumps(result, indent=2) + "\n")
print(json.dumps(result, indent=2))
raise SystemExit(0 if result["status"] == "PASS_BOUNDED_AUDIT" else 1)
