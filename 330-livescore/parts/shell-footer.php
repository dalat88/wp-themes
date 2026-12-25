<?php
defined('ABSPATH') || exit;
?>
<footer class="s101-sole">
    <div class="s101-container s101-sole-grid">
        <div class="s101-sole-about">
            <?php echo s101_brand(); ?>
            <p><?php echo esc_html(S101_SITE['about']); ?></p>
        </div>
        <?php echo s101_foot_columns(); ?>
    </div>
    <div class="s101-container s101-sole-end">
        <p>© <?php echo esc_html(s101_time('Y') . ' ' . S101_SITE['brand']); ?>. Trang độc lập, không thuộc giải đấu hay câu lạc bộ nào.</p>
        <?php echo s101_nav('legal', 's101-notices', 'Chính sách'); ?>
    </div>
</footer>
