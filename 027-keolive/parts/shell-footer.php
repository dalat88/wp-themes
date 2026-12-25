<?php
defined('ABSPATH') || exit;
?>
<footer class="s227-chassis">
    <div class="s227-chassis-in">
        <p class="s227-chassis-say"><?php echo esc_html(S227_SITE['about']); ?></p>
        <?php echo s227_foot_columns(); ?>
    </div>
    <div class="s227-chassis-end">
        <p>© <?php echo esc_html(s227_time('Y') . ' ' . S227_SITE['brand']); ?>. Màn hình này do một nhóm riêng dựng, không gắn với ban tổ chức giải, đội bóng hay bên nhận cược.</p>
        <?php echo s227_nav('legal', 's227-terms', 'Chính sách'); ?>
    </div>
</footer>
