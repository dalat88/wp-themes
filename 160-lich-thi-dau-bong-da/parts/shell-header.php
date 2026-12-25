<?php
defined('ABSPATH') || exit;

$day = s111_sheet_day();
?>
<header class="s111-lead">
    <div class="s111-pad">
        <div class="s111-pad-bar">
            <?php echo s111_brand(); ?>
            <?php echo s111_menu_button(); ?>
        </div>
        <div class="s111-pad-sheet">
            <?php echo s111_sheet($day); ?>
            <?php echo s111_month($day); ?>
        </div>
    </div>
    <div class="s111-index" id="s111-menubox">
        <?php echo s111_nav('main', 's111-tabholder', 'Menu chính'); ?>
        <?php echo s111_nav('top', 's111-aside-links', 'Liên kết phụ'); ?>
    </div>
</header>
