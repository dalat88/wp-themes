<?php
defined('ABSPATH') || exit;
?>
<header class="s281-bench">
    <div class="s281-bench-top">
        <?php echo s281_brand(); ?>
        <p><?php echo esc_html('Phiếu đo ngày ' . s281_time('d/m/Y')); ?></p>
        <?php echo s281_nav('top', 's281-bench-minor', 'Liên kết phụ'); ?>
        <?php echo s281_menu_button(); ?>
    </div>
    <div class="s281-bench-panel" id="s281-dropdown">
        <?php echo s281_nav('main', 's281-elements', 'Menu chính'); ?>
        <?php echo s281_nav('top', 's281-bench-more', 'Liên kết phụ trên điện thoại'); ?>
    </div>
</header>
