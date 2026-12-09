<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php $this->need('header.php'); ?>

<?php while ($this->next()): ?>
<article class="post-item">
    <h2 class="post-title"><a href="<?php $this->permalink(); ?>"><?php $this->title(); ?></a></h2>
    <div class="post-meta post-meta-author">
        <?php echo alice_avatar_img((int) $this->author->uid, $this->author->screenName ?: $this->author->name, 28, 'avatar avatar-xs'); ?>
        <span class="meta-text">
            <span class="author"><?php $this->author(); ?></span>
            <span class="sep">·</span>
            <time datetime="<?php $this->date('c'); ?>"><?php $this->date('Y-m-d'); ?></time>
            <?php if ($this->category): ?>
                <span class="sep">·</span>
                <span class="cat"><?php $this->category(', '); ?></span>
            <?php endif; ?>
        </span>
    </div>
    <div class="post-excerpt">
        <?php $this->excerpt(220, '…'); ?>
    </div>
    <div class="post-foot">
        <a class="more" href="<?php $this->permalink(); ?>">阅读全文 →</a>
    </div>
</article>
<?php endwhile; ?>

<?php $this->pageNav('← 上一页', '下一页 →'); ?>

<?php $this->need('footer.php'); ?>
