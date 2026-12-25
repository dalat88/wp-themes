<?php
defined('ABSPATH') || exit;
?>
<footer class="s126-ground">
    <div class="s126-export">
        <div class="s126-export-about">
            <p class="s126-export-name"><?php echo esc_html(S126_SITE['brand']); ?></p>
            <p><?php echo esc_html(S126_SITE['about']); ?></p>
        </div>
        <?php echo s126_foot_columns(); ?>
    </div>
    <div class="s126-phase">
        <p>Trang phân tích độc lập, không giữ bản quyền hình ảnh trận đấu. <?php echo esc_html(s126_time('Y')); ?></p>
        <?php echo s126_nav('legal', 's126-phase-links', 'Chính sách'); ?>
    </div>
</footer>
