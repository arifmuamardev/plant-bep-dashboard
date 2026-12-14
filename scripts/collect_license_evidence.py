#!/usr/bin/env python3
"""Inventory exact installed package versions and license/notice files, not legal certification."""
import hashlib
import json
import pathlib
import re
import shutil
import sys

mode = sys.argv[1]
root = pathlib.Path(__file__).resolve().parents[1]
out = pathlib.Path(sys.argv[2])
out.mkdir(parents=True, exist_ok=True)
records = []
def collect(name, version, declaration, directory, scope, optional=False):
    directory = pathlib.Path(directory)
    record = {"package": name, "version": version, "declared_license": declaration,
              "scope": scope, "installed": directory.is_dir(), "optional": optional,
              "notice_files": []}
    if directory.is_dir():
        for p in sorted(directory.iterdir()):
            if not p.is_file() or p.is_symlink():
                continue
            if re.match(r"^(?:licen[cs]e|copying|copyright|notice|unlicense)(?:[._ -]|$)", p.name, re.I):
                data = p.read_bytes()
                if len(data) > 500_000:
                    continue
                safe = re.sub(r"[^a-zA-Z0-9._-]+", "_", name + "-" + version)
                rel = pathlib.Path("notices") / safe / p.name
                target = out / rel
                target.parent.mkdir(parents=True, exist_ok=True)
                target.write_bytes(data)
                record["notice_files"].append({"file": str(rel), "sha256": hashlib.sha256(data).hexdigest(), "bytes": len(data)})
    records.append(record)

if mode == "web":
    lock = json.loads((root / "composer.lock").read_text())
    installed = json.loads((root / "vendor/composer/installed.json").read_text())
    installed = {p["name"]: p for p in installed["packages"]}
    for section in ("packages", "packages-dev"):
        for p in lock.get(section, []):
            name = p["name"]
            assert name in installed and installed[name]["version"] == p["version"], name
            collect(name, p["version"], p["license"], root / "vendor" / name, section)
    lock = json.loads((root / "package-lock.json").read_text())
    for name, p in sorted(lock["packages"].items()):
        if not name:
            continue
        directory = root / name
        if directory.is_dir():
            installed = json.loads((directory / "package.json").read_text())
            assert installed["version"] == p["version"], name
        else:
            assert p.get("optional", False), name
        collect(name, p["version"], p["license"], directory, "dev" if p.get("dev") else "runtime", p.get("optional", False))
elif mode == "firmware":
    core = pathlib.Path(sys.argv[3])
    libroot = pathlib.Path(sys.argv[4])
    collect("esp32 Arduino core", "3.3.13", "see installed notices", core, "firmware")
    assert core.is_dir()
    expected = {"WiFiManager":"2.0.17", "LiquidCrystal_PCF8574":"2.3.0", "Adafruit BusIO":"1.17.4",
                "RTClib":"2.1.4", "BH1750":"1.3.0", "Adafruit Unified Sensor":"1.2.0",
                "DHT sensor library":"1.4.7", "ArduinoJson":"7.4.3"}
    found = {}
    for props in sorted(libroot.glob("*/library.properties")):
        fields = dict(line.split("=",1) for line in props.read_text(errors="replace").splitlines() if "=" in line)
        name, version = fields["name"], fields["version"]
        found[name] = version
        collect(name, version, fields.get("license", "see installed notices"), props.parent, "firmware")
        records[-1]["upstream"] = fields.get("url")
        records[-1]["architectures"] = fields.get("architectures")
    assert 'LiquidCrystal I2C' not in found, 'Removed ambiguous LCD library is installed'
    for name, version in expected.items():
        assert found.get(name) == version, (name, found.get(name))
else:
    raise SystemExit("Unknown evidence mode")
missing = [r["package"] for r in records if r["installed"] and not r["notice_files"]]
summary = {"mode": mode, "status": "COLLECTED_REVIEW_REQUIRED", "locked_or_installed_entries": len(records),
           "installed": sum(r["installed"] for r in records),
           "not_installed": [r["package"] for r in records if not r["installed"]],
           "installed_missing_root_notice": missing,
           "notice_file_count": sum(len(r["notice_files"]) for r in records),
           "records": records,
           "limitations": ["Root-level notice-file inventory, not legal interpretation or recursive code provenance.",
                           "Optional packages for other platforms are recorded from lockfile only.",
                           "No vendor code, node_modules, built bundles or firmware binaries are distributed."]}
(out / "inventory.json").write_text(json.dumps(summary, indent=2) + "\n")
print(json.dumps({k:v for k,v in summary.items() if k != "records"}, indent=2))
