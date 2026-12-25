<?php
defined('ABSPATH') || exit;
?>
<header class="s266-plate">
    <div class="s266-plate-in">
        <div class="s266-plate-mark">
            <?php echo s266_brand('s266-maker'); ?>
            <?php echo s266_menu_button('s266-commands'); ?>
        </div>
        <div class="s266-plate-cells" id="s266-commands">
            <div class="s266-plate-up">
                <p><span>Bản vẽ</span> Giải vô địch Đức</p>
                <p><span>Ngày</span> <?php echo esc_html(s266_time('d.m.Y')); ?></p>
                <?php echo s266_nav('top', 's266-plate-top', 'Liên kết phụ'); ?>
            </div>
            <?php echo s266_nav('main', 's266-plate-main', 'Menu chính'); ?>
        </div>
    </div>
</header>
