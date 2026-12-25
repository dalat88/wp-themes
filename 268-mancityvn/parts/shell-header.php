<?php
defined('ABSPATH') || exit;
?>
<header class="s274-legend">
    <div class="s274-legend-top">
        <?php echo s274_brand(); ?>
        <?php echo s274_menu_button(); ?>
    </div>
    <div class="s274-legend-panel" id="s274-navlist">
        <?php echo s274_nav('main', 's274-legend-nav', 'Menu chính'); ?>
        <?php echo s274_nav('top', 's274-legend-minor', 'Liên kết phụ'); ?>
        <p class="s274-legend-note">Bản đồ do người hâm mộ vẽ, không phải trang của câu lạc bộ.</p>
    </div>
</header>
