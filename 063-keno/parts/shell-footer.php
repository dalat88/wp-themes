<?php
defined('ABSPATH') || exit;
?>
<footer class="s166-bottomline">
    <div class="s166-casing">
        <p class="s166-bottomline-about"><?php echo esc_html(S166_SITE['about']); ?></p>
        <div class="s166-bottomline-rows"><?php echo s166_foot_columns(); ?></div>
        <div class="s166-bottomline-end">
            <p>© <?php echo esc_html(s166_time('Y') . ' ' . S166_SITE['brand']); ?>. Trang đọc số độc lập, không thuộc Vietlott hay công ty xổ số nào. Trả thưởng căn cứ vào thông báo của đơn vị phát hành.</p>
            <?php echo s166_nav('legal', 's166-policy', 'Chính sách'); ?>
        </div>
    </div>
</footer>
