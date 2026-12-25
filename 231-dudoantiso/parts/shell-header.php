<?php
defined('ABSPATH') || exit;
?>
<header class="s232-plank">
    <div class="s232-plank-in">
        <?php echo s232_brand(); ?>
        <div class="s232-plank-tray" id="s232-choices">
            <?php echo s232_nav('main', 's232-plank-main', 'Menu chính'); ?>
            <?php echo s232_nav('top', 's232-plank-top', 'Liên kết phụ'); ?>
        </div>
        <?php echo s232_menu_button(); ?>
    </div>
    <div class="s232-teeth" aria-hidden="true"></div>
</header>
