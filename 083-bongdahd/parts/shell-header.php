<?php
defined('ABSPATH') || exit;
?>
<header class="s248-osd">
    <div class="s248-osd-in">
        <?php echo s248_brand(); ?>
        <?php echo s248_menu_button('s248-dropdown'); ?>
        <div class="s248-osd-menu" id="s248-dropdown">
            <?php echo s248_nav('main', 's248-osd-nav', 'Chế độ xem'); ?>
            <?php echo s248_nav('top', 's248-osd-aside', 'Liên kết phụ'); ?>
        </div>
    </div>
</header>
