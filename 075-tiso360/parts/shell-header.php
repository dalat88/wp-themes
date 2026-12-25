<?php
defined('ABSPATH') || exit;
?>
<header class="s204-roof">
    <div class="s204-container s204-roof-in">
        <?php echo s204_brand(); ?>
        <div class="s204-bay" id="s204-menubox">
            <?php echo s204_nav('main', 's204-gates', 'Menu chính'); ?>
            <?php echo s204_nav('top', 's204-minor', 'Liên kết phụ'); ?>
        </div>
        <?php echo s204_menu_button(); ?>
    </div>
</header>
