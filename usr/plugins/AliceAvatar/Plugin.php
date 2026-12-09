<?php

namespace TypechoPlugin\AliceAvatar;

use Typecho\Plugin\PluginInterface;
use Typecho\Widget\Helper\Form;
use Typecho\Widget\Helper\Form\Element\Text;
use Utils\Helper;

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

/**
 * 让每个用户自己设置头像
 *
 * 存储：typecho_options 里 name='alice_avatar', user=<uid>, value=图片地址
 *
 * @package AliceAvatar
 * @author Alice
 * @version 1.0.0
 */
class Plugin implements PluginInterface
{
    public static function activate()
    {
        Helper::addAction('alice-avatar', 'TypechoPlugin\AliceAvatar\Action');
        \Typecho\Plugin::factory('admin/profile.php')->bottom = __CLASS__ . '::renderUploadForm';
    }

    public static function deactivate()
    {
        Helper::removeAction('alice-avatar');
    }

    public static function config(Form $form)
    {
    }

    /**
     * 个人设置里的「头像地址」字段（也可以直接在下面的上传框里传图）
     */
    public static function personalConfig(Form $form)
    {
        $avatar = new Text('avatar', null, null, _t('头像地址'),
            _t('填一个图片 URL，或用下面的上传框直接传图（上传后会覆盖这里）。'));
        $form->addInput($avatar);
        return 'subscriber';
    }

    /**
     * 个人资料页底部的上传表单
     */
    public static function renderUploadForm()
    {
        static $rendered = false;
        if ($rendered) {
            return;
        }
        $rendered = true;

        $security = \Widget\Security::alloc();
        $token = $security->getToken('alice-avatar');
        $user = \Widget\User::alloc();
        $uid = (int) $user->uid;
        $current = $uid > 0 ? self::avatarOf($uid) : '';
        $action = \Typecho\Common::url('/action/alice-avatar', \Widget\Options::alloc()->index);

        echo '<section id="alice-avatar" class="alice-avatar-card">';
        echo '<form method="post" enctype="multipart/form-data" class="alice-avatar-form" action="'
            . htmlspecialchars($action) . '">';
        echo '<input type="hidden" name="_" value="' . htmlspecialchars($token) . '">';
        echo '<div class="alice-avatar-preview">';
        if ($current !== '') {
            echo '<img src="' . htmlspecialchars($current) . '" alt="' . htmlspecialchars($user->screenName) . '">';
        } else {
            echo '<span class="alice-avatar-empty">' . htmlspecialchars(mb_substr($user->screenName ?: '?', 0, 1)) . '</span>';
        }
        echo '</div>';
        echo '<label class="alice-avatar-pick"><input type="file" name="avatar" accept="image/*" required>'
            . '<span>' . _t('选择图片') . '</span></label>';
        echo '<button type="submit" class="btn primary alice-avatar-submit">' . _t('上传头像') . '</button>';
        echo '<p class="alice-avatar-hint">' . _t('jpg / png / gif / webp，≤2MB') . '</p>';
        echo '</form>';
        echo '</section>';

        echo <<<'HTML'
<style>
.alice-avatar-card { margin: 14px 0 0; }
.alice-avatar-form { text-align: center; }
.alice-avatar-preview { display: flex; justify-content: center; margin-bottom: 10px; }
.alice-avatar-preview img,
.alice-avatar-empty {
    width: 84px; height: 84px; border-radius: 50%; object-fit: cover;
    box-shadow: 0 2px 10px rgba(0,0,0,.12);
}
.alice-avatar-empty {
    display: flex; align-items: center; justify-content: center;
    background: #eef1f7; color: #7a879d; font-size: 30px; font-weight: 600;
}
.alice-avatar-pick { display: block; margin: 0 0 8px; cursor: pointer; }
.alice-avatar-pick input[type=file] { display: none; }
.alice-avatar-pick span {
    display: inline-block; padding: 6px 14px; font-size: 13px;
    border: 1px dashed #c3cbd8; border-radius: 999px; color: #5b6778; background: #fafbfd;
}
.alice-avatar-pick span:hover { border-color: #7aa2f7; color: #3a6fd8; background: #f3f7ff; }
.alice-avatar-pick.has-file span { border-style: solid; border-color: #7aa2f7; color: #3a6fd8; }
.alice-avatar-submit { width: 100%; }
.alice-avatar-hint { margin: 8px 0 0; font-size: 12px; color: #98a1b3; }
@media (max-width: 768px) {
    .alice-avatar-card { margin-top: 8px; }
}
</style>
<script>
(function () {
    document.addEventListener('DOMContentLoaded', function () {
        var card = document.getElementById('alice-avatar');
        var input = card && card.querySelector('input[type=file]');
        var pick = card && card.querySelector('.alice-avatar-pick');
        if (input && pick) {
            input.addEventListener('change', function () {
                pick.classList.toggle('has-file', input.files && input.files.length > 0);
                var span = pick.querySelector('span');
                if (span && input.files && input.files[0]) {
                    span.textContent = input.files[0].name.length > 18
                        ? input.files[0].name.slice(0, 15) + '…'
                        : input.files[0].name;
                }
            });
        }
    });
})();
</script>
HTML;
    }

    /**
     * 读取用户头像地址（绝对 URL 或站内路径），没有返回空串
     */
    public static function avatarOf(int $uid): string
    {
        if ($uid <= 0) {
            return '';
        }
        try {
            $db = \Typecho\Db::get();
            $row = $db->fetchRow($db->select('value')->from('table.options')
                ->where('name = ? AND user = ?', 'alice_avatar', $uid)->limit(1));
            return $row ? (string) $row['value'] : '';
        } catch (\Throwable $e) {
            return '';
        }
    }

    public static function setAvatarOf(int $uid, string $url): void
    {
        $db = \Typecho\Db::get();
        $exists = $db->fetchRow($db->select('name')->from('table.options')
            ->where('name = ? AND user = ?', 'alice_avatar', $uid)->limit(1));
        if ($exists) {
            $db->query($db->update('table.options')->rows(['value' => $url])
                ->where('name = ? AND user = ?', 'alice_avatar', $uid));
        } else {
            $db->query($db->insert('table.options')->rows([
                'name' => 'alice_avatar', 'user' => $uid, 'value' => $url,
            ]));
        }
    }
}
