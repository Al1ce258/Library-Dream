<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php $this->need('header.php'); ?>

<h1 class="archive-title"><?php $this->archiveTitle([
    'category' => _t('分类：%s'),
    'search'   => _t('搜索：%s'),
    'tag'      => _t('标签：%s'),
    'author'   => _t('作者：%s')
], '', ''); ?></h1>

<?php if ($this->have()): ?>
    <?php while ($this->next()): ?>
    <article class="post-item">
        <h2 class="post-title"><a href="<?php $this->permalink(); ?>"><?php $this->title(); ?></a></h2>
        <div class="post-meta">
            <time datetime="<?php $this->date('c'); ?>"><?php $this->date('Y-m-d'); ?></time>
        </div>
        <div class="post-excerpt">
            <?php $this->excerpt(180, '…'); ?>
        </div>
    </article>
    <?php endwhile; ?>
    <?php $this->pageNav('← 上一页', '下一页 →'); ?>
<?php else: ?>
    <p class="empty">这里还没有内容。</p>
<?php endif; ?>

<?php $this->need('footer.php'); ?>
