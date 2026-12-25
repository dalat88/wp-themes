<?php
defined('ABSPATH') || exit;
?>
<footer class="s132-dome">
    <div class="s132-dome-in">
        <p class="s132-dome-say"><?php echo esc_html(S132_SITE['about']); ?></p>
        <div class="s132-dome-links"><?php echo s132_foot_columns(); ?></div>
        <?php echo s132_nav('legal', 's132-dome-legal', 'Chính sách'); ?>
        <p class="s132-dome-note">Phần Trăm là trang độc lập, không thuộc giải đấu, câu lạc bộ hay đơn vị phát hành giá nào. Phần trăm là xác suất, không phải lời mời đặt cược. © <?php echo esc_html(s132_time('Y')); ?></p>
    </div>
</footer>
