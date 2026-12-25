<?php
defined('ABSPATH') || exit;
?>
<header class="s177-tape">
    <div class="s177-tape-top">
        <?php echo s177_brand(); ?>
        <?php echo s177_nav('top', 's177-tape-minor', 'Liên kết phụ'); ?>
        <?php echo s177_menu_button('s177-commands'); ?>
    </div>
    <div class="s177-tape-band" id="s177-commands">
        <?php echo s177_nav('main', 's177-tape-main', 'Menu chính'); ?>
        <?php echo s177_search_form(); ?>
    </div>
    <div class="s177-tape-mesh" aria-hidden="true"></div>
</header>
