<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php $this->need('header.php'); ?>

<div class="post">
    <h1 class="post-title">404</h1>
    <p class="post-content">你要找的页面不在这里。<a href="<?php $this->options->siteUrl(); ?>">回首页</a>。</p>
</div>

<?php $this->need('footer.php'); ?>
