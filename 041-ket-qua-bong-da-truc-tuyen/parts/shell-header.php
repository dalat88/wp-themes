<?php
defined('ABSPATH') || exit;
?>
<header class="s103-fillin-top">
    <div class="s103-fillin-id">
        <?php echo s103_brand(); ?>
        <dl class="s103-fillin-date">
            <div><dt>Ngày lập</dt><dd><?php echo esc_html(s103_weekday(s103_day()) . ', ' . s103_time('d/m/Y')); ?></dd></div>
            <div><dt>Giờ mở</dt><dd><?php echo esc_html(s103_time('H:i')); ?></dd></div>
        </dl>
        <?php echo s103_menu_button('s103-commands'); ?>
    </div>
    <div class="s103-dividers" id="s103-commands">
        <?php echo s103_nav('main', 's103-divider', 'Menu chính'); ?>
        <?php echo s103_nav('top', 's103-slip', 'Liên kết phụ'); ?>
    </div>
</header>
