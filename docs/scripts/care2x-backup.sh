#!/bin/sh
# Care2X backup: database + uploads + config. No credentials hardcoded.
# Usage:
#   CARE2X_DB=care2x CARE2X_APP=/Applications/MAMP/htdocs/care2x \
#   MYSQL_PWD=... ./care2x-backup.sh [output-dir]
# Or use a defaults-extra-file: CARE2X_MY_CNF=~/.care2x-my.cnf (chmod 600)
# Env: CARE2X_DB (default care2x), CARE2X_APP (default .),
#      CARE2X_MYSQL_HOST/PORT/USER, MYSQLDUMP/MYSQL binary overrides.
# MAMP example binaries: /Applications/MAMP/Library/bin/mysql57/bin/mysqldump
# Restore (test first, never over live without a fresh live backup):
#   mysql -e "CREATE DATABASE care2x_restore_test"
#   mysql care2x_restore_test < care2x-YYYYMMDD-HHMMSS.sql
#   tar -xzf uploads-YYYYMMDD-HHMMSS.tar.gz -C /path/to/care2x-copy
#   cp inc_init_main.php.YYYYMMDD-HHMMSS /path/to/care2x-copy/include/core/
#   Then point the copy at care2x_restore_test, login, spot-check counts.
set -eu
DB="${CARE2X_DB:-care2x}"
APP="${CARE2X_APP:-.}"
OUT="${1:-./care2x-backups}"
TS="$(date +%Y%m%d-%H%M%S)"
mkdir -p "$OUT"
DUMP="${MYSQLDUMP:-mysqldump}"
OPTS="--single-transaction --routines --triggers --events --hex-blob --default-character-set=utf8mb4"
[ -n "${CARE2X_MY_CNF:-}" ] && OPTS="--defaults-extra-file=$CARE2X_MY_CNF $OPTS"
[ -n "${CARE2X_MYSQL_HOST:-}" ] && OPTS="$OPTS --host=$CARE2X_MYSQL_HOST"
[ -n "${CARE2X_MYSQL_PORT:-}" ] && OPTS="$OPTS --port=$CARE2X_MYSQL_PORT"
[ -n "${CARE2X_MYSQL_USER:-}" ] && OPTS="$OPTS --user=$CARE2X_MYSQL_USER"
# Note: --single-transaction gives a consistent snapshot for InnoDB.
# MyISAM tables (menus/personell until Stage 2) can still change mid-dump;
# run in a quiet window. Do not add --lock-all-tables on a live hospital DB
# without planning downtime.
# shellcheck disable=SC2086
"$DUMP" $OPTS "$DB" > "$OUT/care2x-$TS.sql"
if [ -d "$APP/uploads" ]; then
  tar -czf "$OUT/uploads-$TS.tar.gz" -C "$APP" uploads
fi
if [ -f "$APP/include/core/inc_init_main.php" ]; then
  cp "$APP/include/core/inc_init_main.php" "$OUT/inc_init_main.php.$TS"
  chmod 600 "$OUT/inc_init_main.php.$TS" || true
fi
if command -v sha256sum >/dev/null 2>&1; then
  (cd "$OUT" && sha256sum care2x-"$TS".sql uploads-"$TS".tar.gz 2>/dev/null) > "$OUT/SHA256SUMS.$TS" || true
elif command -v shasum >/dev/null 2>&1; then
  (cd "$OUT" && shasum -a 256 care2x-"$TS".sql uploads-"$TS".tar.gz 2>/dev/null) > "$OUT/SHA256SUMS.$TS" || true
fi
echo "Backup written to $OUT (timestamp $TS). Now test-restore it."
