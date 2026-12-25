<?php
defined('ABSPATH') || exit;
?>
<header class="s250-transport" data-player>
    <div class="s250-scout" aria-hidden="true"><i></i></div>
    <div class="s250-transport-in">
        <?php echo s250_brand(); ?>
        <div class="s250-transport-menu" id="s250-commands">
            <?php echo s250_nav('main', 's250-transport-nav', 'Menu chính'); ?>
            <?php echo s250_nav('top', 's250-transport-aside', 'Liên kết phụ'); ?>
        </div>
        <?php echo s250_menu_button('s250-commands'); ?>
    </div>
</header>
