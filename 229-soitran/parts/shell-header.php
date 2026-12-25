<?php
defined('ABSPATH') || exit;
?>
<header class="s236-reelbox">
    <div class="s236-reelbox-top">
        <?php echo s236_brand(); ?>
        <p>Treo phim lên, bật đèn, nhìn vào trong</p>
        <?php echo s236_nav('top', 's236-reelbox-side', 'Liên kết phụ'); ?>
        <?php echo s236_menu_button(); ?>
    </div>
    <div class="s236-reelbox-strip" id="s236-menulist"><?php echo s236_nav('main', 's236-reelbox-nav', 'Menu chính'); ?></div>
</header>
