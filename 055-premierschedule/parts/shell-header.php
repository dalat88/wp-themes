<?php
defined('ABSPATH') || exit;
?>
<header class="s216-coverart">
    <div class="s216-coverart-label">
        <?php echo s216_brand(); ?>
        <p>Sổ lịch mùa <?php echo esc_html(s216_fb_season_name(39, s216_fb_season(39))); ?></p>
        <?php echo s216_menu_button('s216-menubox'); ?>
    </div>
    <div class="s216-sheet" id="s216-menubox">
        <?php echo s216_nav('main', 's216-index', 'Menu chính'); ?>
        <?php echo s216_nav('top', 's216-minor', 'Liên kết phụ'); ?>
    </div>
</header>
