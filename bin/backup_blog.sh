#!/usr/bin/env bash
# 博客数据备份：DB + 上传文件，只保留一份（覆盖式），并同步到 WebDAV 目录。
# 用法: /www/scripts/backup_blog.sh   （由 root crontab 每日调用）
set -euo pipefail

SITE=/www/wwwroot/blog
DB=/www/wwwroot/blog_data/blog.db
OUT=/www/server/ops-backup/blog-latest.tar.gz
WDIR=/www/server/webdav/data/backup
TMP=$(mktemp -d)
trap 'rm -rf "$TMP"' EXIT

mkdir -p "$(dirname "$OUT")" "$WDIR"

# 1) SQLite 一致性备份（不能在写事务中直接 cp）
sqlite3 "$DB" ".backup '$TMP/blog.db'"
sqlite3 "$TMP/blog.db" "PRAGMA integrity_check;" | grep -qx ok

# 2) 打包（数据库 + 上传内容）
mkdir -p "$TMP/payload"
mv "$TMP/blog.db" "$TMP/payload/blog.db"
cp -a "$SITE/usr/uploads" "$TMP/payload/uploads"
tar czf "$OUT.tmp" -C "$TMP/payload" .
mv "$OUT.tmp" "$OUT"          # 覆盖，始终只有一份

# 3) 同步到 WebDAV（rclone 容器挂载的目录）
cp -f "$OUT" "$WDIR/blog-latest.tar.gz"
chown www:www "$WDIR/blog-latest.tar.gz"

# 4) 自检：能读且有内容
SIZE=$(stat -c %s "$OUT")
ENTRIES=$(tar tzf "$OUT" | wc -l)
[ "$SIZE" -gt 10000 ] || { echo "backup too small: $SIZE" >&2; exit 1; }

echo "$(date '+%F %T') ok size=${SIZE} entries=${ENTRIES}" >> /www/server/ops-backup/backup.log
