<?php
defined('ABSPATH') || exit;
?>
<header class="s148-lobby">
    <div class="s148-lobby-in">
        <?php echo s148_brand(); ?>
        <div class="s148-lobby-menu" id="s148-navlist">
            <?php echo s148_nav('main', 's148-doors', 'Các phòng'); ?>
            <?php echo s148_nav('top', 's148-porter', 'Người trông nhà'); ?>
        </div>
        <?php echo s148_menu_button('s148-navlist'); ?>
    </div>
</header>
