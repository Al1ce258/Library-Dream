<?php

namespace TypechoPlugin\AliceAvatar;

use Typecho\Request;
use Widget\ActionInterface;
use Widget\Notice;
use Widget\Options;
use Widget\Security;
use Widget\User;

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

/**
 * 处理 /action/alice-avatar 的上传
 *
 * 校验顺序：已登录 → token → 文件类型/大小 → 落盘 → 写 options
 */
class Action implements ActionInterface
{
    private const MAX_BYTES = 2 * 1024 * 1024;
    private const ALLOWED = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_GIF  => 'gif',
        IMAGETYPE_WEBP => 'webp',
    ];

    public function execute()
    {
        $this->action();
    }

    private function go(string $url): void
    {
        header('Location: ' . $url, true, 302);
        exit;
    }

    public function action()
    {
        $options = Options::alloc();
        $user = User::alloc();
        $back = $options->adminUrl . 'profile.php';

        if (!$user->hasLogin()) {
            $this->go($options->loginUrl . '?referer=' . urlencode($back));
        }

        $token = Security::alloc()->getToken('alice-avatar');
        if (!hash_equals($token, (string) Request::getInstance()->get('_'))) {
            Notice::alloc()->set(_t('请求校验失败，请重试'), 'error');
            $this->go($back);
        }

        if (empty($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
            Notice::alloc()->set(_t('没有收到文件，或上传失败'), 'error');
            $this->go($back);
        }

        $file = $_FILES['avatar'];
        if ($file['size'] > self::MAX_BYTES) {
            Notice::alloc()->set(_t('图片不能超过 2MB'), 'error');
            $this->go($back);
        }

        $info = @getimagesize($file['tmp_name']);
        if (!$info || !isset(self::ALLOWED[$info[2]])) {
            Notice::alloc()->set(_t('只支持 jpg / png / gif / webp'), 'error');
            $this->go($back);
        }

        $ext = self::ALLOWED[$info[2]];
        $dir = __TYPECHO_ROOT_DIR__ . '/usr/uploads/avatars';
        if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
            Notice::alloc()->set(_t('无法创建头像目录'), 'error');
            $this->go($back);
        }

        // 每个用户只保留一个文件
        foreach (glob($dir . '/' . (int) $user->uid . '.*') as $old) {
            @unlink($old);
        }

        $name = (int) $user->uid . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
            Notice::alloc()->set(_t('保存失败，请检查目录权限'), 'error');
            $this->go($back);
        }
        @chmod($dir . '/' . $name, 0644);

        $url = rtrim($options->siteUrl, '/') . '/usr/uploads/avatars/' . $name . '?v=' . time();
        Plugin::setAvatarOf((int) $user->uid, $url);

        Notice::alloc()->set(_t('头像已更新'), 'success');
        $this->go($back);
    }
}
