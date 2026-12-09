#!/usr/bin/env bash
# 合并上游更新。用法: bin/sync-upstream.sh typecho|theme [ref]
# ref 省略时取本地镜像里最新的 v1.* tag
set -euo pipefail
cd "$(dirname "$0")/.."

kind=${1:-}
ref=${2:-}

[ -z "$(git status --porcelain)" ] || { echo "工作区不干净，先提交或 stash"; exit 1; }

# 本项目不跟踪 .github（推送含 workflow 的提交需要额外 token 权限）。
# 上游合并会把它带回来，这里就地丢弃，避免每次升级手工处理。
drop_github() {
  local paths
  paths=$(git ls-files -u -- .github | awk '{print $4}' | sort -u)
  if [ -n "$paths" ]; then
    echo "==> 丢弃 .github 的合并结果（本项目不跟踪）"
    echo "$paths" | while read -r p; do
      [ -n "$p" ] && git update-index --force-remove -- "$p"
    done
  fi
  if git ls-files --error-unmatch .github >/dev/null 2>&1; then
    git ls-files .github | while read -r p; do
      git update-index --force-remove -- "$p"
    done
  fi
  rm -rf .github
  return 0
}

# 这两个文件本项目整体重写过（行尾策略 + 忽略规则）。冲突时保留本项目版本，
# 上游版本另存一份备查。
take_ours_for() {
  local f="$1"
  [ -n "$(git ls-files -u -- "$f")" ] || return 0
  git show ":3:$f" > "/tmp/upstream-$(basename "$f").$(date +%H%M)" 2>/dev/null || true
  git checkout --ours -- "$f"
  git add -- "$f"
  echo "==> $f 保留本项目版本；上游版本已存 /tmp/upstream-$(basename "$f").*"
}

case "$kind" in
  typecho)
    git fetch /www/git/typecho.git 'refs/tags/*:refs/tags/*' --prune
    ref=${ref:-$(git tag -l 'v1.*' | sort -V | tail -1)}
    echo "==> 合并 Typecho $ref"
    git tag -f "pre-sync-$(date +%Y%m%d-%H%M)" >/dev/null
    git merge --no-ff --no-commit "$ref" || true
    ;;
  theme)
    git fetch /www/git/shufeicat.git 'refs/tags/*:refs/tags/*' --prune
    ref=${ref:-$(git tag -l 'v1.*' | sort -V | tail -1)}
    echo "==> 合并主题 $ref（subtree）"
    git tag -f "pre-sync-$(date +%Y%m%d-%H%M)" >/dev/null
    git subtree pull --prefix=usr/themes/ShuFeiCat /www/git/shufeicat.git "$ref" --squash || true
    ;;
  *) echo "用法: $0 typecho|theme [ref]"; exit 1;;
esac

drop_github
take_ours_for .gitignore
take_ours_for .gitattributes

# 其余冲突必须人工处理，通常是主题里带 [本地改动] 的那几个文件
left=$(git diff --name-only --diff-filter=U)
if [ -n "$left" ]; then
  echo
  echo "!! 仍需手工解决："
  echo "$left" | sed 's/^/   /'
  echo "   解决后：git add <文件> && git commit"
  exit 2
fi

git commit -q -m "chore(sync): 合并上游 $kind $ref" || true
git sparse-checkout reapply 2>/dev/null || true
bin/verify.sh
echo
echo "==> 完成后：按 LOCAL-PATCHES.md 逐条确认补丁仍生效，再打 tag"
echo "    git tag deploy-\$(date +%Y%m%d-%H%M)"
