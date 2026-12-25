<?php
defined('ABSPATH') || exit;
?>
<footer class="s298-bottomline">
    <div class="s298-envelope">
        <p class="s298-bottomline-say"><b><?php echo esc_html(S298_SITE['brand']); ?></b> <i>danh từ riêng</i>. <?php echo esc_html(S298_SITE['about']); ?> Do một nhóm người đọc sách bóng đá biên tập, không phải ấn phẩm của IFAB hay liên đoàn nào.</p>
        <div class="s298-bottomline-links"><?php echo s298_foot_columns(); ?></div>
        <div class="s298-bottomline-end">
            <p>© <?php echo esc_html(s298_time('Y') . ' ' . S298_SITE['brand']); ?></p>
            <?php echo s298_nav('legal', 's298-terms', 'Chính sách'); ?>
        </div>
    </div>
</footer>
