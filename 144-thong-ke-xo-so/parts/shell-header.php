<?php
defined('ABSPATH') || exit;
?>
<header class="s157-front">
    <?php echo s157_brand(); ?>
    <p class="s157-front-say"><?php echo esc_html(get_bloginfo('description')); ?></p>
    <?php echo s157_menu_button(); ?>
</header>
<div class="s157-index" id="s157-choices">
    <?php echo s157_nav('main', 's157-index-tabs', 'Mục lục sổ'); ?>
    <?php echo s157_nav('top', 's157-index-more', 'Liên kết phụ'); ?>
</div>
