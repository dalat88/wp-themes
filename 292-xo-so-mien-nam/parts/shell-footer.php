<?php
defined('ABSPATH') || exit;
?>
<footer class="s154-river">
    <div class="s154-river-say">
        <?php echo s154_brand(); ?>
        <p><?php echo esc_html(S154_SITE['about']); ?></p>
        <p>Trang này độc lập, không phải của công ty xổ số kiến thiết tỉnh nào ở miền Nam, không bán và không giữ hộ vé.</p>
    </div>
    <?php echo s154_foot_columns(); ?>
    <div class="s154-river-bed">
        <?php echo s154_nav('legal', 's154-terms', 'Chính sách'); ?>
        <p>© <?php echo esc_html(s154_time('Y') . ' ' . S154_SITE['brand']); ?></p>
    </div>
</footer>
