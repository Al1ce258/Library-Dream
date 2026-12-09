#!/usr/bin/env bash
# 移除不应出现在生产站根的开发产物。上游合并会把它们带回来，合并后跑一次。
set -uo pipefail
cd "$(dirname "$0")/.."

paths=(install install.php tools .github admin/src
       CODE_OF_CONDUCT.md CONTRIBUTING.md SECURITY.md
       .editorconfig .phpstorm.meta.php)

for p in "${paths[@]}"; do
  if git ls-files --error-unmatch "$p" >/dev/null 2>&1; then
    git rm -r -q "$p" 2>/dev/null || true
    echo "removed $p"
  fi
done

[ -z "$(git status --porcelain)" ] || echo "（有变更，记得提交）"
