<?php
defined('ABSPATH') || exit;
?>
<header class="s247-radio">
    <div class="s247-radio-in">
        <?php echo s247_brand(); ?>
        <?php echo s247_nav('top', 's247-radio-aside', 'Liên kết phụ'); ?>
        <?php echo s247_menu_button('s247-dropdown'); ?>
        <div class="s247-presets" id="s247-dropdown"><?php echo s247_nav('main', 's247-presets-nav', 'Phím nhớ kênh'); ?></div>
    </div>
</header>
