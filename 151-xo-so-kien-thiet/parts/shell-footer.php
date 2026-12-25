<?php
defined('ABSPATH') || exit;
?>
<footer class="s151-back">
    <div class="s151-back-in">
        <section class="s151-back-terms">
            <h2>Mặt sau tờ vé</h2>
            <ol>
                <li><?php echo esc_html(S151_SITE['about']); ?></li>
                <li>Đây là trang độc lập, không thuộc công ty xổ số, hội đồng giám sát hay đơn vị phát hành vé nào.</li>
                <li>Vé được trả thưởng theo biên bản của công ty phát hành, không theo số liệu ở đây.</li>
                <li>Người dưới 18 tuổi không được mua vé số.</li>
            </ol>
        </section>
        <div class="s151-back-links"><?php echo s151_foot_columns(); ?></div>
        <div class="s151-back-end">
            <p>© <?php echo esc_html(s151_time('Y') . ' ' . S151_SITE['brand']); ?></p>
            <?php echo s151_nav('legal', 's151-terms', 'Chính sách'); ?>
        </div>
    </div>
</footer>
