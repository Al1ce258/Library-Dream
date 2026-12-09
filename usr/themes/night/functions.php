<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>

<?php
/**
 * 读取用户自定义头像（插件 AliceAvatar 写入 options 表）
 */
function alice_avatar_url(int $uid): string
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

/**
 * 没有头像时的首字母圆标（内联 SVG，不依赖外部服务、不外泄邮箱）
 */
function alice_letter_avatar(string $name, int $size = 40): string
{
    $ch = mb_substr(trim($name) !== '' ? trim($name) : '?', 0, 1, 'UTF-8');
    $palette = ['#7aa2f7', '#f7768e', '#9ece6a', '#e0af68', '#bb9af7', '#7dcfff'];
    $color = $palette[abs(crc32($name)) % count($palette)];
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="' . $size . '" height="' . $size . '" viewBox="0 0 40 40">'
        . '<rect width="40" height="40" rx="20" fill="' . $color . '" opacity="0.18"/>'
        . '<text x="20" y="26" font-family="-apple-system,PingFang SC,sans-serif" font-size="18" '
        . 'font-weight="600" text-anchor="middle" fill="' . $color . '">'
        . htmlspecialchars($ch, ENT_QUOTES) . '</text></svg>';
    return 'data:image/svg+xml;charset=utf-8,' . rawurlencode($svg);
}

/**
 * 输出头像 <img>
 */
function alice_avatar_img(int $uid, string $name, int $size = 40, string $class = 'avatar'): string
{
    $url = alice_avatar_url($uid);
    if ($url === '') {
        $url = alice_letter_avatar($name, $size);
    }
    return '<img class="' . $class . '" src="' . htmlspecialchars($url) . '" alt="'
        . htmlspecialchars($name) . '" width="' . $size . '" height="' . $size . '" loading="lazy">';
}

/**
 * 按用户名取 uid（给评论区头像用）
 */
function alice_uid_by_name(string $name): int
{
    try {
        $db = \Typecho\Db::get();
        $row = $db->fetchRow($db->select('uid')->from('table.users')
            ->where('name = ? OR screenName = ?', $name, $name)->limit(1));
        return $row ? (int) $row['uid'] : 0;
    } catch (\Throwable $e) {
        return 0;
    }
}
?>
