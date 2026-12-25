<?php
defined('ABSPATH') || exit;
?>
<header class="s261-legend">
    <div class="s261-legend-in">
        <?php echo s261_brand('s261-cartouche'); ?>
        <div class="s261-course" id="s261-commands">
            <?php echo s261_nav('main', 's261-bearings', 'Menu chính'); ?>
            <?php echo s261_nav('top', 's261-asides', 'Liên kết phụ'); ?>
        </div>
        <?php echo s261_menu_button('s261-commands'); ?>
    </div>
    <div class="s261-scalebar" aria-hidden="true"></div>
</header>
