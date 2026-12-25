<?php
defined('ABSPATH') || exit;
?>
<footer class="s266-legend">
    <div class="s266-legend-in">
        <div class="s266-legend-note">
            <strong><?php echo esc_html(S266_SITE['brand']); ?></strong>
            <p><?php echo esc_html(S266_SITE['about']); ?></p>
        </div>
        <?php echo s266_foot_columns(); ?>
        <p class="s266-legend-sign"><span>Người vẽ</span> Nhóm người hâm mộ bóng đá Đức. DFL và các câu lạc bộ không duyệt, không tham gia bản vẽ này.</p>
        <div class="s266-legend-law"><span>Quy định</span><?php echo s266_nav('legal', 's266-legend-links', 'Chính sách'); ?></div>
        <p class="s266-legend-year"><span>Năm</span> © <?php echo esc_html(s266_time('Y')); ?></p>
    </div>
</footer>
