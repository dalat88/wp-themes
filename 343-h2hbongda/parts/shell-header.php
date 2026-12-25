<?php
defined('ABSPATH') || exit;
?>
<header class="s282-span">
    <div class="s282-span-in">
        <?php echo s282_brand(); ?>
        <div class="s282-span-cable" id="s282-navlist">
            <svg viewBox="0 0 1000 60" preserveAspectRatio="none" aria-hidden="true"><path d="M0 2Q500 100 1000 2" fill="none"/></svg>
            <?php echo s282_nav('main', 's282-hang', 'Menu chính'); ?>
            <?php echo s282_nav('top', 's282-span-more', 'Liên kết phụ trên điện thoại'); ?>
        </div>
        <?php echo s282_nav('top', 's282-span-minor', 'Liên kết phụ'); ?>
        <?php echo s282_menu_button(); ?>
    </div>
</header>
