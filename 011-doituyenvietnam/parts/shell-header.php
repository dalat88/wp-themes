<?php
defined('ABSPATH') || exit;
?>
<header class="s292-upper">
    <?php echo s292_brand(); ?>
    <?php echo s292_menu_button('s292-choices'); ?>
    <div class="s292-compartment" id="s292-choices">
        <?php echo s292_nav('top', 's292-minor', 'Liên kết phụ'); ?>
        <?php echo s292_nav('main', 's292-blades', 'Menu chính'); ?>
    </div>
</header>
