<?php
defined('ABSPATH') || exit;
?>
<header class="s195-cap">
    <div class="s195-shellbox s195-cap-top">
        <p>Phiếu ngày <?php echo esc_html(s195_time('d/m/Y')); ?></p>
        <?php echo s195_nav('top', 's195-cap-more', 'Liên kết phụ'); ?>
    </div>
    <div class="s195-shellbox s195-cap-form">
        <div class="s195-cap-brand">
            <?php echo s195_brand(); ?>
            <?php echo s195_menu_button('s195-dropdown'); ?>
        </div>
        <div class="s195-cap-cells" id="s195-dropdown">
            <?php echo s195_nav('main', 's195-ticks', 'Chọn loại phiếu'); ?>
        </div>
    </div>
</header>
