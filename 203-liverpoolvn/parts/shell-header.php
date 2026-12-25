<?php
defined('ABSPATH') || exit;
?>
<header class="s272-sheet">
    <div class="s272-sheet-row">
        <?php echo s272_nav('top', 's272-sheet-minor', 'Liên kết phụ'); ?>
        <?php echo s272_brand(); ?>
        <p class="s272-sheet-fan">Trang của người hâm mộ</p>
        <?php echo s272_menu_button(); ?>
    </div>
    <div class="s272-sheet-panel" id="s272-menubox">
        <?php echo s272_nav('main', 's272-sheet-nav', 'Menu chính'); ?>
    </div>
</header>
