<?php
defined('ABSPATH') || exit;
?>
<header class="s201-beam">
    <div class="s201-beam-in">
        <p class="s201-beam-day"><?php echo esc_html(s201_weekday(s201_day())); ?><b><?php echo esc_html(s201_time('d/m/Y')); ?></b></p>
        <div class="s201-sign"><?php echo s201_brand(); ?></div>
        <?php echo s201_nav('top', 's201-beam-minor', 'Liên kết phụ'); ?>
        <?php echo s201_menu_button(); ?>
    </div>
    <div class="s201-slab" id="s201-commands">
        <?php echo s201_nav('main', 's201-commands', 'Menu chính'); ?>
        <?php echo s201_nav('top', 's201-slab-minor', 'Liên kết phụ trên điện thoại'); ?>
    </div>
</header>
