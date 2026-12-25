<?php
defined('ABSPATH') || exit;
?>
<header class="s172-truss">
    <div class="s172-truss-in">
        <?php echo s172_brand(); ?>
        <div class="s172-truss-panel" id="s172-commands">
            <?php echo s172_nav('main', 's172-truss-main', 'Menu chính'); ?>
            <?php echo s172_nav('top', 's172-truss-minor', 'Liên kết phụ'); ?>
        </div>
        <p class="s172-truss-clock" aria-hidden="true"><?php echo esc_html(s172_time('d.m')); ?></p>
        <?php echo s172_menu_button('s172-commands'); ?>
    </div>
</header>
