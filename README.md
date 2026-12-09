# Rabbit-Hole 站点源码

Typecho 站点（down.rb-hole.top）的**唯一源码来源**。线上目录 `/www/wwwroot/blog` 就是这个仓库的工作区，不是另存一份再同步。

## 为什么有这个仓库

站点的组件都带本地改动。原先的维护方式是在服务器上直接改文件，"改了什么"只存在于文件内容里，升级上游时只能凭记忆重做。这个仓库把改动变成**提交**：上游代码是基线，我的改动叠在上面，升级时合并而不是重写。

## 上游与版本

| 组件 | 上游 | 当前基线 |
|---|---|---|
| Typecho | `github.com/typecho/typecho` | `v1.3.0`（tag，即基线提交的父） |
| 主题 ShuFeiCat | `github.com/smcloudcat/shufeicat-typecho`（AGPL-3.0） | `v1.5.1`（subtree，squash 导入） |

本地补丁逐条记录在 [`LOCAL-PATCHES.md`](LOCAL-PATCHES.md)。

## 目录

```
admin/             Typecho 后台（profile.php 有本地补丁）
var/               Typecho 内核
usr/themes/ShuFeiCat   主题（subtree，含本地补丁）
usr/themes/night       自写深色主题（已停用，保留）
usr/plugins/AliceAvatar 自写头像上传插件
bin/               同步、备份、校验脚本
```

## 不进仓库的东西

| 路径 | 原因 |
|---|---|
| `config.inc.php` | 站点配置，含数据库路径。样例见 `config.inc.php.example` |
| `blog_data/blog.db` | 文章、评论、主题设置全在这里 |
| `usr/uploads/` | 访客上传、头像、封面图 |
| 证书、口令 | 一律不落地到仓库 |

**推论**：仓库再好，DB 丢了站就没了。数据库备份见 `bin/backup_blog.sh`。

## 新机器 / 迁移

```bash
git clone https://github.com/Al1ce258/Library-Dream.git /www/wwwroot/blog
cd /www/wwwroot/blog && bin/setup-sparse.sh     # 必须：只检出运行文件
cp config.inc.php.example config.inc.php        # 填数据库路径
```

`bin/setup-sparse.sh` 不是可选项：仓库里带着上游的 `install/`、`tools/`、`admin/src/`，不跑这一步它们会出现在站根。

## 日常

改代码就在本目录改，然后：

```bash
git diff                    # 先看改了什么
git add -p                  # 分块暂存
git commit -m "patch(xxx): 为什么改"
git tag deploy-$(date +%Y%m%d-%H%M)
```

回滚：

```bash
git checkout deploy-20261209-1130 -- <file>   # 单文件
git checkout deploy-20261209-1130             # 整体（工作区）
```

## 升级上游

```bash
bin/sync-upstream.sh typecho    # 或 theme
```

脚本会先打 tag、再合并、再语法检查；合并后需要重新跑一遍 `bin/verify.sh`。

## 许可

Typecho 为 GPLv2；ShuFeiCat 主题为 AGPL-3.0。本站以网络服务形式提供，源码随本仓库公开。
