<?php
defined('ABSPATH') || exit;
?>
<header class="s239-house">
    <div class="s239-house-bar">
        <?php echo s239_brand(); ?>
        <?php echo s239_menu_button(); ?>
    </div>
    <div class="s239-bill" id="s239-menulist">
        <div class="s239-bill-in">
            <p class="s239-bill-top">Chương trình biểu diễn</p>
            <?php echo s239_nav('main', 's239-bill-nav', 'Menu chính'); ?>
            <?php echo s239_nav('top', 's239-bill-side', 'Liên kết phụ'); ?>
        </div>
    </div>
</header>
