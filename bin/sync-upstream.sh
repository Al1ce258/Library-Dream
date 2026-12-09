#!/usr/bin/env bash
# 合并上游更新。用法: bin/sync-upstream.sh typecho|theme [ref]
# 默认: typecho -> 最新 tag；theme -> 最新 tag
set -euo pipefail
cd "$(dirname "$0")/.."

kind=${1:-}
ref=${2:-}

[ -z "$(git status --porcelain)" ] || { echo "工作区不干净，先提交或 stash"; exit 1; }

case "$kind" in
  typecho)
    git fetch /www/git/typecho.git 'refs/tags/*:refs/tags/*' --prune
    ref=${ref:-$(git tag -l 'v1.*' | sort -V | tail -1)}
    echo "==> 合并 Typecho $ref"
    git tag -f "pre-sync-$(date +%Y%m%d-%H%M)" >/dev/null
    git merge --no-ff "$ref" || { echo "!! 有冲突，解决后 git commit"; exit 2; }
    ;;
  theme)
    git fetch /www/git/shufeicat.git 'refs/tags/*:refs/tags/*' --prune
    ref=${ref:-$(git tag -l 'v1.*' | sort -V | tail -1)}
    echo "==> 合并主题 $ref（subtree）"
    git tag -f "pre-sync-$(date +%Y%m%d-%H%M)" >/dev/null
    git subtree pull --prefix=usr/themes/ShuFeiCat /www/git/shufeicat.git "$ref" --squash || {
      echo "!! subtree 有冲突，解决后 git commit"; exit 2; }
    ;;
  *) echo "用法: $0 typecho|theme [ref]"; exit 1;;
esac

bash bin/trim-prod.sh || true
bin/verify.sh
echo "==> 完成后请按 LOCAL-PATCHES.md 逐条确认补丁仍生效，再 git tag deploy-\$(date +%Y%m%d-%H%M)"
