<?php
defined('ABSPATH') || exit;
?>
<header class="s164-console">
    <div class="s164-shellbox s164-console-in">
        <?php echo s164_brand(); ?>
        <?php echo s164_menu_button('s164-choices'); ?>
        <div class="s164-console-panel" id="s164-choices">
            <?php echo s164_nav('main', 's164-keypad', 'Menu chính'); ?>
            <?php echo s164_nav('top', 's164-console-links', 'Liên kết phụ'); ?>
        </div>
    </div>
</header>
