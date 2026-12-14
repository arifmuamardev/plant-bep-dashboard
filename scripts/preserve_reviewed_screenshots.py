#!/usr/bin/env python3
"""Preserve exactly the reviewed screenshots from the pinned private CI artifact."""
import hashlib
import json
import pathlib
import struct
import sys
import zipfile

root = pathlib.Path(__file__).resolve().parents[1]
manifest = json.loads((root / "docs/screenshots/manifest.json").read_text())
zip_path = pathlib.Path(sys.argv[1])
entries = manifest["screenshots"] + [manifest["receipt"]]
with zipfile.ZipFile(zip_path) as z:
    names = z.namelist()
    assert len(names) == len(entries)
    assert set(names) == {e["name"] for e in entries}
    contents = {}
    for e in entries:
        data = z.read(e["name"])
        assert len(data) == e["bytes"], e["name"]
        assert hashlib.sha256(data).hexdigest() == e["sha256"], e["name"]
        if e["name"].endswith(".png"):
            assert data[:8] == b"\x89PNG\r\n\x1a\n"
            assert struct.unpack(">II", data[16:24]) == (e["width"], e["height"])
        contents[e["path"]] = data
    receipt = json.loads(contents[manifest["receipt"]["path"]])
    assert receipt["status"] == "PASS"
    assert receipt["fixture"]["sensor_records"] == 120
    assert len(receipt["fixture"]["sessions"]) == 2
    assert receipt["fixture"]["event_count"] == 4
    assert receipt["fixture"]["biological_measurements"] == 0
    for key in ("page_errors", "http_5xx", "blocked_nonallowlisted_requests"):
        assert receipt[key] == []
    for path, data in contents.items():
        dest = root / path
        assert dest.parent == root / "docs/screenshots"
        dest.write_bytes(data)
print("PASS: 8 exact reviewed PNGs and passing original receipt preserved.")
