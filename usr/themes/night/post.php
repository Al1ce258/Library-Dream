<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php $this->need('header.php'); ?>

<article class="post">
    <h1 class="post-title"><?php $this->title(); ?></h1>
    <div class="post-meta post-meta-author">
        <?php echo alice_avatar_img((int) $this->author->uid, $this->author->screenName ?: $this->author->name, 32, 'avatar avatar-sm'); ?>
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

    <div class="post-content">
        <?php $this->content(); ?>
    </div>

    <?php if ($this->tags): ?>
    <div class="post-tags">
        <?php $this->tags(' ', true, ''); ?>
    </div>
    <?php endif; ?>
</article>

<?php $this->need('comments.php'); ?>

<?php $this->need('footer.php'); ?>
