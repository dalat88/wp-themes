<?php
defined('ABSPATH') || exit;
?>
<header class="s186-titleblock">
    <div class="s186-titleblock-name">
        <?php echo s186_brand(); ?>
        <?php echo s186_menu_button(); ?>
    </div>
    <div class="s186-titleblock-body" id="s186-dropdown">
        <?php echo s186_nav('main', 's186-sheets', 'Menu chính'); ?>
        <?php echo s186_nav('top', 's186-sheets-small', 'Liên kết phụ'); ?>
        <dl class="s186-titleblock-data">
            <div><dt>Ngày vẽ</dt><dd><?php echo esc_html(s186_time('d/m/Y')); ?></dd></div>
            <div><dt>Múi giờ</dt><dd>UTC+7</dd></div>
        </dl>
    </div>
</header>
