<?php
defined('ABSPATH') || exit;
?>
<header class="s138-thread">
    <?php echo s138_brand(); ?>
    <div class="s138-thread-run" id="s138-menubox">
        <?php echo s138_nav('main', 's138-thread-main', 'Menu chính'); ?>
        <?php echo s138_nav('top', 's138-thread-more', 'Liên kết phụ'); ?>
    </div>
    <?php echo s138_menu_button('s138-menubox'); ?>
</header>
