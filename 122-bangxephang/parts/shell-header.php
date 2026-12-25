<?php
defined('ABSPATH') || exit;
?>
<header class="s286-lobby">
    <div class="s286-lobby-in">
        <div class="s286-lobby-name">
            <?php echo s286_brand(); ?>
            <?php echo s286_menu_button(); ?>
        </div>
        <div class="s286-lobby-board" id="s286-menubox">
            <?php echo s286_nav('main', 's286-lobby-floors', 'Menu chính'); ?>
            <?php echo s286_nav('top', 's286-lobby-desk', 'Liên kết phụ'); ?>
        </div>
    </div>
</header>
