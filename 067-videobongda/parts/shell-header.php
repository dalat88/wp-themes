<?php
defined('ABSPATH') || exit;
?>
<header class="s245-namebox">
    <div class="s245-namebox-in">
        <?php echo s245_brand(); ?>
        <div class="s245-namebox-lines" id="s245-menulist">
            <?php echo s245_nav('top', 's245-namebox-side', 'Liên kết phụ'); ?>
            <?php echo s245_nav('main', 's245-namebox-main', 'Nhãn phân loại'); ?>
        </div>
        <?php echo s245_menu_button('s245-menulist'); ?>
    </div>
    <div class="s245-stripes" aria-hidden="true"></div>
</header>
