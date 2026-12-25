<?php
defined('ABSPATH') || exit;
?>
<header class="s150-foyer">
    <div class="s150-foyer-top">
        <?php echo s150_brand(); ?>
        <p>Chỉ chiếu clip từ kênh chính chủ</p>
        <?php echo s150_menu_button('s150-menulist'); ?>
    </div>
    <div class="s150-reelbox" id="s150-menulist">
        <?php echo s150_nav('main', 's150-reelbox-frames', 'Chương trình'); ?>
        <?php echo s150_nav('top', 's150-reelbox-usher', 'Quầy vé'); ?>
    </div>
</header>
