#!/usr/bin/env python3
"""Care2X security grep gate (ratchet).

Compares current fixed-pattern counts (count_patterns.py) against
baseline.json. FAILS (exit 1) if:
  - any category total increases, or
  - a file appears in a category that was not in that category at baseline
    (even if the total went down -- new sites must not hide behind fixes).
Decreases are reported. Run before every package build:
  python3 grep_gate.py [--root CLONE] [--baseline baseline.json]
Updating the baseline is a deliberate act: re-run count_patterns.py and
record why in README.md. Never update it to make a red gate green.
"""
import argparse, json, sys
from pathlib import Path

sys.path.insert(0, str(Path(__file__).parent))
from count_patterns import count_tree, CATEGORIES


def main(argv=None):
    ap = argparse.ArgumentParser()
    ap.add_argument("--root", default=str(Path(__file__).resolve().parents[2]))
    ap.add_argument("--baseline", default=str(Path(__file__).parent / "baseline.json"))
    a = ap.parse_args(argv)
    base = json.loads(Path(a.baseline).read_text())
    cur = count_tree(Path(a.root))
    failures = []
    for cat in CATEGORIES:
        b, c = base["totals"].get(cat, 0), cur["totals"].get(cat, 0)
        status = "OK " if c <= b else "FAIL"
        print(f"{status} {cat}: baseline {b} -> current {c} ({c - b:+d})")
        if c > b:
            failures.append(f"{cat} increased {b} -> {c}")
        base_files = {f for f, v in base["per_file"].items() if v.get(cat)}
        cur_files = {f for f, v in cur["per_file"].items() if v.get(cat)}
        for f in sorted(cur_files - base_files):
            failures.append(f"new file in {cat}: {f}")
            print(f"FAIL new file in {cat}: {f}")
    if failures:
        print(f"\nGREP GATE FAILED ({len(failures)} problem(s))")
        return 1
    print("\nGREP GATE PASSED")
    return 0


if __name__ == "__main__":
    sys.exit(main())
