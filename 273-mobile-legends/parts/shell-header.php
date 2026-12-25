<?php
defined('ABSPATH') || exit;
?>
<header class="s189-sky">
    <?php echo s189_brand(); ?>
    <?php echo s189_nav('top', 's189-sky-side', 'Liên kết phụ'); ?>
    <div class="s189-dock">
        <p class="s189-thumbpic"><a href="<?php echo esc_url(s189_url('es-day')); ?>">Lịch</a><a href="<?php echo esc_url(s189_url('es-results')); ?>">Kết quả</a></p>
        <div class="s189-dock-menu" id="s189-choices"><?php echo s189_nav('main', 's189-dock-nav', 'Menu chính'); ?></div>
        <?php echo s189_menu_button(); ?>
    </div>
</header>
