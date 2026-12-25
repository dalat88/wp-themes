<?php
defined('ABSPATH') || exit;
?>
<header class="s276-portico">
    <div class="s276-portico-in">
        <?php echo s276_brand(); ?>
        <?php echo s276_menu_button(); ?>
        <div class="s276-portico-menu" id="s276-menulist">
            <?php echo s276_nav('main', 's276-portico-nav', 'Menu chính'); ?>
            <?php echo s276_nav('top', 's276-portico-minor', 'Liên kết phụ'); ?>
        </div>
    </div>
    <div class="s276-dentil" aria-hidden="true"></div>
</header>
