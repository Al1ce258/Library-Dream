#!/usr/bin/env bash
# 站点健康检查：不依赖外网，直连本机 nginx 并指定 Host。
set -uo pipefail
HOST=${1:-down.rb-hole.top}
fail=0
check() {
  local path="$1" want="$2" code
  code=$(curl -s -k --resolve "$HOST:443:127.0.0.1" -o /dev/null -w '%{http_code}' "https://$HOST$path")
  if [ "$code" != "$want" ]; then
    printf 'FAIL %-16s want=%s got=%s\n' "$path" "$want" "$code"
    fail=1
  else
    printf 'ok   %-16s %s\n' "$path" "$code"
  fi
}
check / 200
check /admin/ 302
check /nonexistent-check-xyz 404

# 主题与插件的关键文件能被 PHP 解析（语法层面）
while IFS= read -r f; do
  php -l "$f" >/dev/null 2>&1 || { echo "FAIL php -l $f"; fail=1; }
done < <(find /www/wwwroot/blog/usr/themes/ShuFeiCat /www/wwwroot/blog/usr/plugins/AliceAvatar \
           -name '*.php' -not -path '*/cache/*')

[ "$fail" -eq 0 ] && echo "ALL OK" || echo "HAS FAILURES"
exit "$fail"
