<?php
defined('ABSPATH') || exit;
?>
<header class="s128-wall">
    <div class="s128-wall-in">
        <?php echo s128_brand(); ?>
        <p class="s128-wall-line">Mỗi đội một ngăn tủ.</p>
        <?php echo s128_menu_button(); ?>
    </div>
    <div class="s128-flank" id="s128-menubox">
        <?php echo s128_nav('main', 's128-hooks', 'Menu chính'); ?>
        <?php echo s128_nav('top', 's128-flank-top', 'Liên kết phụ'); ?>
    </div>
</header>
