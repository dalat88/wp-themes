<?php
defined('ABSPATH') || exit;
?>
<header class="s243-cabinet">
    <div class="s243-cabinet-in">
        <div class="s243-badge"><?php echo s243_brand(); ?></div>
        <div class="s243-tuner" id="s243-choices">
            <?php echo s243_nav('main', 's243-tuner-main', 'Dải kênh'); ?>
            <?php echo s243_nav('top', 's243-tuner-top', 'Liên kết phụ'); ?>
        </div>
        <?php echo s243_menu_button('s243-choices'); ?>
    </div>
    <div class="s243-bars" aria-hidden="true"></div>
</header>
