<?php
defined('ABSPATH') || exit;
?>
<?php echo s123_nav('top', 's123-minor', 'Liên kết phụ'); ?>
<header class="s123-dock">
    <?php echo s123_brand(); ?>
    <div class="s123-slab" id="s123-navlist">
        <?php echo s123_nav('main', 's123-orbits', 'Menu chính'); ?>
    </div>
    <?php echo s123_menu_button(); ?>
</header>
