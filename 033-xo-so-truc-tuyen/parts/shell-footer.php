<?php
defined('ABSPATH') || exit;
?>
<footer class="s156-system">
    <div class="s156-system-bar">Thông tin về trang</div>
    <div class="s156-system-in">
        <div class="s156-system-say">
            <h2><?php echo esc_html(S156_SITE['brand']); ?></h2>
            <p><?php echo esc_html(S156_SITE['about']); ?></p>
            <p>Trang độc lập, không phải cổng trực tuyến của Vietlott hay của công ty xổ số nào, và không bán vé qua mạng.</p>
        </div>
        <div class="s156-tree"><?php echo s156_foot_columns(); ?></div>
    </div>
    <div class="s156-system-status">
        <?php echo s156_nav('legal', 's156-notices', 'Chính sách'); ?>
        <p>© <?php echo esc_html(s156_time('Y') . ' ' . S156_SITE['brand']); ?></p>
    </div>
</footer>
