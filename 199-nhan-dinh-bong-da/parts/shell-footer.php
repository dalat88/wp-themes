<?php
defined('ABSPATH') || exit;
?>
<footer class="s131-colophon">
    <div class="s131-container">
        <div class="s131-colophon-say">
            <?php echo s131_brand(); ?>
            <p><?php echo esc_html(S131_SITE['about']); ?></p>
        </div>
        <div class="s131-colophon-index"><?php echo s131_foot_columns(); ?></div>
        <div class="s131-colophon-end">
            <p>Góc Khán Đài là trang đọc độc lập, không đại diện cho giải đấu hay câu lạc bộ nào xuất hiện trong bài. <?php echo esc_html(s131_time('Y')); ?>.</p>
            <?php echo s131_nav('legal', 's131-rules', 'Chính sách'); ?>
        </div>
    </div>
</footer>
