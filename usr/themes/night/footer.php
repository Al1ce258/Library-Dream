</main>
<footer class="site-footer">
    <div class="wrap">
        <span>&copy; <?php echo date('Y'); ?> <?php $this->options->title(); ?></span>
        <span class="sep">·</span>
        <a href="<?php $this->options->siteUrl(); ?>"><?php _e('由 Typecho 驱动'); ?></a>
    </div>
</footer>
<script>
/* 评论首字母头像：不依赖 Gravatar，避免把访客邮箱发给第三方 */
(function () {
    var palette = ['#7aa2f7', '#f7768e', '#9ece6a', '#e0af68', '#bb9af7', '#7dcfff'];
    function hash(s) {
        var h = 0;
        for (var i = 0; i < s.length; i++) { h = (h * 31 + s.charCodeAt(i)) | 0; }
        return Math.abs(h);
    }
    var specialAvatar = <?php $u = alice_uid_by_name('alice'); echo json_encode($u > 0 ? alice_avatar_url($u) : ''); ?>;
    var specialName = 'alice';

    function mk(name) {
        if (specialAvatar && (name || '').trim().toLowerCase() === specialName) {
            var img = document.createElement('img');
            img.className = 'avatar avatar-comment';
            img.src = specialAvatar;
            img.alt = name;
            return img;
        }
        var ch = (name || '?').trim().charAt(0) || '?';
        var color = palette[hash(name || '?') % palette.length];
        var span = document.createElement('span');
        span.className = 'avatar avatar-comment';
        span.style.background = color + '2e';
        span.style.color = color;
        span.textContent = ch;
        return span;
    }
    document.querySelectorAll('#comments .comment-list > li, #comments .comment-list .children > li').forEach(function (li) {
        var a = li.querySelector('.comment-author');
        if (!a || li.querySelector('.avatar-comment')) { return; }
        var name = a.textContent.replace(/\s+/g, ' ').trim();
        var span = mk(name);
        var body = li.querySelector('.comment-content');
        if (body && body.parentNode) {
            body.parentNode.insertBefore(span, body);
        }
    });
})();
</script>
</body>
</html>
