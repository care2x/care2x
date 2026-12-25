#!/usr/bin/env python3
"""Care2X security grep gate -- fixed-pattern counting script (static only).

Counts are grep-like and reproducible: same tree -> same numbers.
Re-baselined 2026-12-25 (see README.md in this directory).

SCOPE (2026-12-25)
  Files: *.php (incl. *.inc.php) and *.tpl under the clone root, EXCLUDING
  vendor/, classes/ (bundled third-party libraries), language/, cache/,
  uploads/, docs/, help/ (static help text), .git/. First-party code only;
  installer/ IS counted (first-party). Compiled templates live in cache/
  and are excluded with it.
  Module grouping: modules/<name>, else first path component, else "(root)".

PATTERNS (fixed; change = new baseline, recorded in PATTERNS.md)
  Line-based categories count matching LINES; call categories count CALLS
  (balanced-paren extraction, quote-aware). Comment lines are NOT stripped
  (grep parity); a commented-out site still counts. That is deliberate:
  the ratchet only needs a stable denominator, and Stage 5 verifies residuals
  by reading code, not by trusting this count to be zero-able blindly.

  interpolated_sql   SQL string literals (see below) that are double-quoted
                     and contain $var / {$...} interpolation. Counted per
                     literal, not per line.
  concatenated_sql   SQL string literals adjacent to '.' concatenation with
                     a variable on the other side. Counted per literal.
                     A literal is "SQL" if it matches SELECT..FROM |
                     INSERT INTO | UPDATE <t> SET | DELETE FROM |
                     REPLACE INTO, or is a continuation fragment starting
                     WHERE|AND|OR|VALUES|SET|ORDER BY|GROUP BY|LIMIT|JOIN
                     containing a comparison. Literals are extracted from
                     <?php regions only, quote/escape aware. Multi-part
                     queries count once per literal part.
  execute_total      ->Execute( calls (any receiver).
  execute_no_params  ->Execute( calls whose argument list has NO top-level
                     comma (i.e. no bound-parameter argument).
  selectlimit_no_params  ->SelectLimit( with <4 top-level arguments.
  addslashes         addslashes( occurrences.
  echo_var           lines with echo/print/<?= followed on the line by $var.
  superglobal_echo   lines echoing/printing $_GET|$_POST|$_REQUEST|
                     $_COOKIE|$_FILES|$_SERVER directly.
  forms_total        <form ...> tags.
  post_forms         <form ... method=post ...> (quotes optional).
  get_action_links   (mode|action|task|op)=(delete|del|remove|cancel|save|
                     update|activate|deactivate|archive|discharge|finalize|
                     approve|reject|void|pay) in a URL/string context.
  get_action_handlers comparisons $mode/$action/... == 'delete' etc. or
                     case 'delete': -- handlers that act on such a parameter.
  unserialize_total  unserialize( calls.
  unserialize_no_allowed_classes  unserialize( without allowed_classes in args.
  weak_rand          rand(|mt_rand(|srand(|mt_srand(|lcg_value( occurrences
                     (word-boundary; makeRand counted separately).
  makerand           makeRand( occurrences (definition + calls).
  extract_calls      extract( occurrences.
  htmlspecialchars   htmlspecialchars(|htmlentities( occurrences (context).
  header_location_var  header('Location: ... $var lines.
  builder_calls      insertDataFromArray|updateDataFromArray|
                     insertDataFromInternalArray|updateDataFromInternalArray
                     calls (Stage 1 surface).
  where_assignments  ->where = / $this->where = assignments (Stage 1 surface).

Usage:
  count_patterns.py [--root CLONE] [--out DIR]   # writes counts.json,
        counts_by_module.csv, counts.md, baseline.json into DIR
  Importable: count_tree(root) -> dict (used by grep_gate.py).
"""
import argparse, csv, json, os, re, sys
from collections import Counter, defaultdict
from pathlib import Path

EXCLUDE_DIRS = {"vendor", "classes", "language", "cache", "uploads", "docs", "help", ".git"}
EXTS = {".php", ".tpl"}

SQL_LITERAL = re.compile(
    r"(\bSELECT\b.*\bFROM\b|\bINSERT\s+INTO\b|\bUPDATE\s+[`\w$]+\s+SET\b"
    r"|\bDELETE\s+FROM\b|\bREPLACE\s+INTO\b)", re.I | re.S)
SQL_FRAGMENT = re.compile(
    r"^\s*(WHERE|AND|OR|VALUES|SET|ORDER\s+BY|GROUP\s+BY|LIMIT|LEFT\s+JOIN|JOIN)\b.*[=<>]",
    re.I | re.S)
INTERP_IN_LITERAL = re.compile(r"(?<!\\)(\$[A-Za-z_][A-Za-z0-9_]*|\{\$)")
ECHO_VAR = re.compile(r"(\becho\b|\bprint\b|<\?=)[^;\n]*\$[A-Za-z_]")
SG_ECHO = re.compile(r"(\becho\b|\bprint\b|<\?=)[^;\n]*\$_(GET|POST|REQUEST|COOKIE|FILES|SERVER)\b")
FORM = re.compile(r"<form\b[^>]*>", re.I)
POST_FORM = re.compile(r"<form\b[^>]*\bmethod\s*=\s*[\"']?\s*post\b", re.I)
ACTIONS = r"(delete|del|remove|cancel|save|update|activate|deactivate|archive|discharge|finalize|approve|reject|void|pay)"
GET_LINK = re.compile(r"\b(mode|action|task|op)=" + ACTIONS + r"\b", re.I)
GET_HANDLER = re.compile(
    r"(\$(mode|action|task|op)\s*==+\s*[\"']" + ACTIONS + r"[\"']"
    r"|[\"']" + ACTIONS + r"[\"']\s*==+\s*\$(mode|action|task|op)"
    r"|\bcase\s+[\"']" + ACTIONS + r"[\"']\s*:)", re.I)
HEADER_LOC = re.compile(r"header\s*\(\s*[\"']Location:[^;\n]*\$", re.I)

OCCURRENCE_PATTERNS = {
    "addslashes": re.compile(r"\baddslashes\s*\("),
    "weak_rand": re.compile(r"(?<![A-Za-z0-9_])(rand|mt_rand|srand|mt_srand|lcg_value)\s*\("),
    "makerand": re.compile(r"\bmakeRand\s*\("),
    "extract_calls": re.compile(r"(?<![A-Za-z0-9_>])extract\s*\("),
    "htmlspecialchars": re.compile(r"\b(htmlspecialchars|htmlentities)\s*\("),
    "php_eval": re.compile(r"(?<![A-Za-z0-9_>])eval\s*\("),
    "md5_calls": re.compile(r"\bmd5\s*\("),
    "move_uploaded_file": re.compile(r"\bmove_uploaded_file\s*\("),
    "javascript_href": re.compile(r"javascript:", re.I),
    "builder_calls": re.compile(
        r"\b(insertDataFromArray|updateDataFromArray|insertDataFromInternalArray|updateDataFromInternalArray)\s*\("),
    "where_assignments": re.compile(r"(->where|\$this->where)\s*=[^=]"),
}

CATEGORIES = [
    "interpolated_sql", "concatenated_sql", "execute_total", "execute_no_params",
    "selectlimit_no_params", "addslashes", "echo_var", "superglobal_echo",
    "forms_total", "post_forms", "get_action_links", "get_action_handlers",
    "unserialize_total", "unserialize_no_allowed_classes", "weak_rand",
    "makerand", "extract_calls", "htmlspecialchars", "header_location_var",
    "php_eval", "md5_calls", "move_uploaded_file", "javascript_href",
    "builder_calls", "where_assignments",
]


def module_of(rel: str) -> str:
    parts = rel.split("/")
    if len(parts) == 1:
        return "(root)"
    if parts[0] == "modules" and len(parts) > 2:
        return "modules/" + parts[1]
    return parts[0]


def iter_files(root: Path):
    for dirpath, dirnames, filenames in os.walk(root):
        dirnames[:] = sorted(d for d in dirnames if d not in EXCLUDE_DIRS)
        for fn in sorted(filenames):
            p = Path(dirpath) / fn
            if p.suffix.lower() in EXTS:
                yield p


def extract_calls(text: str, name: str):
    """Yield argument-list strings for ->name( / name( calls, quote-aware."""
    pat = re.compile(r"\b" + re.escape(name) + r"\s*\(")
    for m in pat.finditer(text):
        i = m.end()  # just past '('
        depth, quote, esc, start = 1, None, False, i
        while i < len(text) and depth > 0:
            c = text[i]
            if esc:
                esc = False
            elif c == "\\" and quote:
                esc = True
            elif quote:
                if c == quote:
                    quote = None
            elif c in "\"'":
                quote = c
            elif c == "(":
                depth += 1
            elif c == ")":
                depth -= 1
            i += 1
        yield text[start:i - 1]


def top_level_commas(args: str) -> int:
    depth, quote, esc, n = 0, None, False, 0
    for c in args:
        if esc:
            esc = False
        elif c == "\\" and quote:
            esc = True
        elif quote:
            if c == quote:
                quote = None
        elif c in "\"'":
            quote = c
        elif c in "([{":
            depth += 1
        elif c in ")]}":
            depth -= 1
        elif c == "," and depth == 0:
            n += 1
    return n



def php_regions(text: str):
    if "<?" not in text:
        yield text
        return
    for m in re.finditer(r"<\?(?:php|=)?(.*?)(?:\?>|$)", text, re.S):
        yield m.group(1)


def string_literals(text: str):
    """Yield (quote, content, before_context, after_context) for string
    literals inside <?php regions. Comments are skipped."""
    for region in php_regions(text):
        i, n = 0, len(region)
        while i < n:
            ch = region[i]
            if region.startswith("//", i) or ch == "#":
                j = region.find("\n", i)
                i = n if j < 0 else j + 1
            elif region.startswith("/*", i):
                j = region.find("*/", i)
                i = n if j < 0 else j + 2
            elif ch in "\"'":
                j = i + 1
                while j < n:
                    if region[j] == "\\":
                        j += 2
                        continue
                    if region[j] == ch:
                        break
                    j += 1
                yield ch, region[i + 1:j], region[max(0, i - 80):i], region[j + 1:j + 81]
                i = j + 1
            else:
                i += 1


def count_file(text: str) -> Counter:
    c = Counter()
    for quote, content, before, after in string_literals(text):
        if SQL_LITERAL.search(content) or SQL_FRAGMENT.search(content):
            if quote == '"' and INTERP_IN_LITERAL.search(content):
                c["interpolated_sql"] += 1
            if (before.rstrip().endswith(".") and "$" in before[-60:]) or \
               (after.lstrip().startswith(".") and "$" in after[:60]):
                c["concatenated_sql"] += 1
    for line in text.splitlines():
        if ECHO_VAR.search(line):
            c["echo_var"] += 1
        if SG_ECHO.search(line):
            c["superglobal_echo"] += 1
        if HEADER_LOC.search(line):
            c["header_location_var"] += 1
        c["get_action_links"] += len(GET_LINK.findall(line))
        c["get_action_handlers"] += len(GET_HANDLER.findall(line))
    c["forms_total"] = len(FORM.findall(text))
    c["post_forms"] = len(POST_FORM.findall(text))
    for name, pat in OCCURRENCE_PATTERNS.items():
        c[name] = len(pat.findall(text))
    for args in extract_calls(text, "Execute"):
        c["execute_total"] += 1
        if top_level_commas(args) == 0:
            c["execute_no_params"] += 1
    for args in extract_calls(text, "SelectLimit"):
        if top_level_commas(args) < 3:
            c["selectlimit_no_params"] += 1
    for args in extract_calls(text, "unserialize"):
        c["unserialize_total"] += 1
        if "allowed_classes" not in args:
            c["unserialize_no_allowed_classes"] += 1
    return c


def count_tree(root: Path) -> dict:
    per_file, per_module = {}, defaultdict(Counter)
    files_scanned = 0
    for p in iter_files(root):
        rel = p.relative_to(root).as_posix()
        text = p.read_text(encoding="utf-8", errors="replace")
        counts = count_file(text)
        files_scanned += 1
        nz = {k: counts[k] for k in CATEGORIES if counts[k]}
        if nz:
            per_file[rel] = nz
        mod = module_of(rel)
        for k in CATEGORIES:
            per_module[mod][k] += counts[k]
        per_module[mod]["_files"] += 1
    totals = {k: sum(per_module[m][k] for m in per_module) for k in CATEGORIES}
    return {
        "root": str(root),
        "files_scanned": files_scanned,
        "categories": CATEGORIES,
        "totals": totals,
        "per_module": {m: {k: per_module[m][k] for k in CATEGORIES + ["_files"]}
                       for m in sorted(per_module)},
        "per_file": per_file,
    }


def write_outputs(result: dict, out: Path):
    out.mkdir(parents=True, exist_ok=True)
    (out / "counts.json").write_text(json.dumps(result, indent=1, sort_keys=True))
    baseline = {
        "note": "Re-baseline 2026-12-25, first-party scope (classes/ excluded). Ratchet: no category total may "
                "increase and no new file may enter a category. Regenerate "
                "only deliberately (count_patterns.py) and record why.",
        "files_scanned": result["files_scanned"],
        "totals": result["totals"],
        "per_file": result["per_file"],
    }
    (out / "baseline.json").write_text(json.dumps(baseline, indent=1, sort_keys=True))
    with open(out / "counts_by_module.csv", "w", newline="") as f:
        w = csv.writer(f)
        w.writerow(["module", "files"] + CATEGORIES)
        for mod, row in result["per_module"].items():
            w.writerow([mod, row["_files"]] + [row[k] for k in CATEGORIES])
        w.writerow(["TOTAL", result["files_scanned"]] +
                   [result["totals"][k] for k in CATEGORIES])
    lines = [
        "# Security grep-gate counts (fixed patterns, static)",
        "",
        f"Files scanned: {result['files_scanned']} (*.php/*.tpl first-party, "
        "excl. vendor/, classes/, language/, cache/, uploads/, docs/, help/). Patterns: see README.md / "
        "count_patterns.py docstring. Comment lines count (grep parity).",
        "",
        "## Headline totals",
        "",
        "| category | count | files |",
        "|---|---:|---:|",
    ]
    for k in CATEGORIES:
        nfiles = sum(1 for v in result["per_file"].values() if v.get(k))
        lines.append(f"| {k} | {result['totals'][k]} | {nfiles} |")
    lines += ["", "## Per module", "",
              "| module | files | " + " | ".join(CATEGORIES) + " |",
              "|---|---:|" + "---:|" * len(CATEGORIES)]
    for mod, row in result["per_module"].items():
        lines.append(f"| {mod} | {row['_files']} | " +
                     " | ".join(str(row[k]) for k in CATEGORIES) + " |")
    lines.append(f"| **TOTAL** | {result['files_scanned']} | " +
                 " | ".join(f"**{result['totals'][k]}**" for k in CATEGORIES) + " |")
    (out / "counts.md").write_text("\n".join(lines) + "\n")


def main(argv=None):
    ap = argparse.ArgumentParser()
    ap.add_argument("--root", default=str(Path.home() / "workspace/code/care2x"))
    ap.add_argument("--out", default=str(Path(__file__).parent))
    a = ap.parse_args(argv)
    result = count_tree(Path(a.root))
    write_outputs(result, Path(a.out))
    print(f"scanned {result['files_scanned']} files under {a.root}")
    for k in CATEGORIES:
        print(f"  {k}: {result['totals'][k]}")
    return 0


if __name__ == "__main__":
    sys.exit(main())
