<?php
defined('ABSPATH') || exit;
?>
<header class="s240-index">
    <div class="s240-index-top">
        <?php echo s240_brand(); ?>
        <?php echo s240_menu_button(); ?>
    </div>
    <div class="s240-index-body" id="s240-menulist">
        <p class="s240-index-name">1. Số liệu</p>
        <?php echo s240_nav('main', 's240-index-nav', 'Menu chính'); ?>
        <p class="s240-index-name">2. Phương pháp</p>
        <?php echo s240_nav('top', 's240-index-nav s240-index-nav-two', 'Liên kết phụ'); ?>
        <p class="s240-index-date">Bản ngày <?php echo esc_html(s240_time('d/m/Y')); ?></p>
    </div>
</header>
