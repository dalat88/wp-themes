<?php
defined('ABSPATH') || exit;
?>
<header class="s280-fence">
    <?php echo s280_brand(); ?>
    <?php echo s280_menu_button(); ?>
    <div class="s280-fence-menu" id="s280-menulist">
        <?php echo s280_nav('main', 's280-fence-nav', 'Menu chính'); ?>
        <?php echo s280_nav('top', 's280-fence-minor', 'Liên kết phụ'); ?>
    </div>
</header>
