<?php
defined('ABSPATH') || exit;
?>
<header class="s117-crest">
    <div class="s117-crest-in">
        <?php echo s117_brand(); ?>
        <?php echo s117_menu_button(); ?>
        <div class="s117-plaque" id="s117-navlist">
            <?php echo s117_nav('main', 's117-plaque-main', 'Menu chính'); ?>
            <?php echo s117_nav('top', 's117-plaque-side', 'Liên kết phụ'); ?>
        </div>
    </div>
</header>
