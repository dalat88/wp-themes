<?php
defined('ABSPATH') || exit;
?>
<header class="s205-printer">
    <div class="s205-printer-top">
        <?php echo s205_brand(); ?>
        <p class="s205-printer-led"><i></i><span>In lúc <?php echo esc_html(s205_time('H:i')); ?></span></p>
        <?php echo s205_menu_button(); ?>
    </div>
    <div class="s205-block" id="s205-commands">
        <?php echo s205_nav('main', 's205-keys-pad', 'Menu chính'); ?>
        <?php echo s205_nav('top', 's205-minor', 'Liên kết phụ'); ?>
    </div>
    <div class="s205-slot"></div>
</header>
