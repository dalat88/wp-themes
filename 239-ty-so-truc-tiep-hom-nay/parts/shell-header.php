<?php
defined('ABSPATH') || exit;
?>
<header class="s104-kick">
    <?php echo s104_brand(); ?>
    <nav class="s104-kick-quick" aria-label="Lối nhanh">
        <a href="<?php echo esc_url(s104_url('live')); ?>">Đang đá</a>
        <a href="<?php echo esc_url(s104_url('fixtures')); ?>">Lịch</a>
    </nav>
    <?php echo s104_menu_button('s104-menulist'); ?>
</header>
<div class="s104-curtain" id="s104-menulist">
    <div class="s104-curtain-in">
        <?php echo s104_nav('main', 's104-big', 'Menu chính'); ?>
        <?php echo s104_nav('top', 's104-small', 'Liên kết phụ'); ?>
    </div>
</div>
