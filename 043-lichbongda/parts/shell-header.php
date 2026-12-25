<?php
defined('ABSPATH') || exit;

$today = s211_day();
?>
<header class="s211-summit">
    <div class="s211-summit-in">
        <p class="s211-leaf<?php echo s211_time('w') === '0' ? ' s211-leaf-sunday' : ''; ?>">
            <span><?php echo esc_html(s211_weekday($today)); ?></span>
            <b><?php echo s211_time('j'); ?></b>
            <small>Tháng <?php echo s211_time('n'); ?></small>
        </p>
        <div class="s211-summit-name">
            <?php echo s211_brand(); ?>
            <?php echo s211_menu_button('s211-commands'); ?>
        </div>
        <div class="s211-pane" id="s211-commands">
            <?php echo s211_nav('main', 's211-commands', 'Menu chính'); ?>
            <?php echo s211_nav('top', 's211-minor', 'Liên kết phụ'); ?>
        </div>
    </div>
</header>
