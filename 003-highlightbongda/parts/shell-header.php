<?php
defined('ABSPATH') || exit;
?>
<header class="s244-carousel">
    <div class="s244-carousel-top">
        <?php echo s244_brand(); ?>
        <?php echo s244_menu_button('s244-commands'); ?>
    </div>
    <div class="s244-carousel-strip" id="s244-commands">
        <?php echo s244_nav('main', 's244-carousel-main', 'Cuộn menu'); ?>
        <?php echo s244_nav('top', 's244-carousel-side', 'Liên kết phụ'); ?>
    </div>
</header>
