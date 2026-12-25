<?php
defined('ABSPATH') || exit;
?>
<header class="s119-crest">
    <?php echo s119_brand(); ?>
    <?php echo s119_menu_button(); ?>
    <div class="s119-cells" id="s119-menulist">
        <?php echo s119_nav('main', 's119-cells-main', 'Menu chính'); ?>
        <?php echo s119_nav('top', 's119-cells-side', 'Liên kết phụ'); ?>
    </div>
</header>
