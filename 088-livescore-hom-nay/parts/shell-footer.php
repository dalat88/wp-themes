<?php
defined('ABSPATH') || exit;
?>
<footer class="s105-casing s105-shelf">
    <div class="s105-shelf-about">
        <?php echo s105_brand(); ?>
        <p><?php echo esc_html(S105_SITE['about']); ?></p>
        <p>Không liên đoàn, giải đấu hay câu lạc bộ nào đứng sau trang này.</p>
    </div>
    <?php echo s105_foot_columns(); ?>
    <div class="s105-shelf-law">
        <?php echo s105_nav('legal', 's105-law', 'Chính sách'); ?>
        <span>© <?php echo esc_html(s105_time('Y') . ' ' . S105_SITE['brand']); ?></span>
    </div>
</footer>
