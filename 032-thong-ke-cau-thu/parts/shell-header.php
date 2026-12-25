<?php
defined('ABSPATH') || exit;
?>
<header class="s127-binder">
    <div class="s127-binder-in">
        <?php echo s127_nav('top', 's127-binder-top', 'Liên kết phụ'); ?>
        <?php echo s127_brand(); ?>
        <p class="s127-binder-line">Mặt trước là người, mặt sau là số.</p>
        <?php echo s127_menu_button(); ?>
    </div>
    <div class="s127-binder-menu" id="s127-commands">
        <?php echo s127_nav('main', 's127-set', 'Menu chính'); ?>
        <?php echo s127_nav('top', 's127-binder-more', 'Trang thông tin'); ?>
    </div>
</header>
