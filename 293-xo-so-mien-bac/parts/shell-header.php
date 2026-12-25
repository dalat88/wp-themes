<?php
defined('ABSPATH') || exit;
?>
<header class="s153-gatehouse">
    <div class="s153-roof" aria-hidden="true"><span></span></div>
    <div class="s153-lintel">
        <?php echo s153_nav('top', 's153-lintel-side', 'Liên kết phụ'); ?>
        <?php echo s153_brand('s153-plaque'); ?>
        <p class="s153-lintel-day"><?php echo esc_html(s153_weekday(s153_day()) . ', ' . s153_time('d/m/Y')); ?></p>
        <?php echo s153_menu_button(); ?>
    </div>
    <div class="s153-beam" id="s153-choices">
        <?php echo s153_nav('main', 's153-beam-menu', 'Menu chính'); ?>
    </div>
</header>
