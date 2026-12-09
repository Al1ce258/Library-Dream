#!/usr/bin/env bash
# 只检出运行所需文件：开发产物（install/ tools/ .github/ admin/src/ 等）
# 留在索引里但不落到站根。新机器 clone 后必须先跑这一条。
set -euo pipefail
cd "$(dirname "$0")/.."

git sparse-checkout init --no-cone
git sparse-checkout set \
  '/*' \
  '!/.github/' '!/tools/' '!/install/' '!/install.php' '!/admin/src/' \
  '!/CONTRIBUTING.md' '!/CODE_OF_CONDUCT.md' '!/SECURITY.md' \
  '!/.editorconfig' '!/.phpstorm.meta.php'
git sparse-checkout reapply

echo "sparse-checkout 已配置（站根只留运行文件）"
git status --short | head -5
