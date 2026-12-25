<?php
defined('ABSPATH') || exit;
?>
<header class="s284-front">
    <div class="s284-front-label">
        <?php echo s284_brand(); ?>
        <p>Album cầu thủ, quyển <?php echo esc_html(s284_time('m/Y')); ?></p>
    </div>
    <?php echo s284_nav('top', 's284-front-minor', 'Liên kết phụ'); ?>
    <?php echo s284_menu_button(); ?>
    <div class="s284-index" id="s284-navlist">
        <?php echo s284_nav('main', 's284-index-tabs', 'Menu chính'); ?>
        <?php echo s284_nav('top', 's284-index-more', 'Liên kết phụ trên điện thoại'); ?>
    </div>
</header>
