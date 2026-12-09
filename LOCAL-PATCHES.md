# 本地补丁清单

> 「2 开」的全部内容 = 这张表。每条对应一个提交，提交消息以 `patch(theme):` / `patch(core):` 开头。
> 上游升级后，按下表逐条确认补丁仍然生效。文件里保留了 `[本地改动 YYYY-MM-DD]` 注释便于定位。

## 主题（usr/themes/ShuFeiCat）

| # | 文件 | 改了什么 | 为什么 | 日期 |
|---|---|---|---|---|
| 1 | `core/storage-drivers.php` | 修复 `testConnection()` 恒返回 false | 上游缺陷：后台「测试上传」必然失败，无法判断存储是否配好 | 12-08 |
| 2 | `core/storage-hooks.php` | 让「子目录」配置对真实上传生效，与 testConnection / listImages 保持一致 | 上游缺陷：检测用子目录、上传不用，文件落到错误位置 | 12-08 |
| 3 | `core/template-helpers.php` | 缩略图 `thumbnailSource=local` 时从本站图库（`usr/uploads`）随机取 | 不想依赖外链图床，避免读者侧请求第三方 | 12-08 |
| 4 | `core/template-helpers.php` | 评论头像：注册用户优先用本站上传，其次 Gravatar | 不把访客邮箱交给第三方 | 12-08 |
| 5 | `core/template-helpers.php` | 站点头像优先跟随站长账号自己上传的头像（`options: alice_avatar`） | 换头像不用改模板 | 12-08 |
| 6 | `core/template-helpers.php` | 页脚统计：站点存活时间 + 访问人数 | 站点信息需求 | 12-08 |
| 7 | `footer.php` | 页脚横向平铺、版权与备案置底、层级压在侧边栏之上 | 布局缺陷修复 | 12-08 |
| 8 | `comments.php` | 评论头像优先本站头像 | 同 #4 | 12-08 |
| 9 | `header.php` | 增加 `apple-touch-icon` | iOS 主屏图标 | 12-08 |

## Typecho 内核

| # | 文件 | 改了什么 | 为什么 | 日期 |
|---|---|---|---|---|
| 10 | `admin/profile.php` | 后台个人设置的头像区改为插件渲染的上传框（与 Gravatar 展示合一） | 配合 AliceAvatar 插件 | 12-08 |

## 自有组件（无上游）

| 组件 | 说明 |
|---|---|
| `usr/plugins/AliceAvatar` | 头像上传插件。图片落 `usr/uploads/avatars/<uid>.<ext>`；故意不把访客邮箱送 Gravatar |
| `usr/themes/night` | 自写深色主题，760px 单栏。已被 ShuFeiCat 取代，保留备用 |

## 仓库层面的偏离（非代码逻辑）

| # | 内容 | 为什么 |
|---|---|---|
| A | `install/`、`install.php`、`tools/`、`.github/`、上游文档、`admin/src/` 留在索引但不检出（`bin/setup-sparse.sh`） | 生产站不需要开发产物；安装器留在站根是重装/覆盖风险。用删除会与上游每次合并都冲突（实测 9 处），用 sparse 则不冲突 |
| B | 全库统一 LF 行尾 | 线上历史文件是 CRLF，与上游混合会在每次合并时产生整文件冲突 |
| C | `config.inc.php`、`blog_data/`、`usr/uploads/` 不入库 | 凭据与数据 |

> A 项由 sparse-checkout 保证：文件在索引里、不在磁盘上，合并时不会产生 modify/delete 冲突。新机器 clone 后先跑 `bin/setup-sparse.sh`。
