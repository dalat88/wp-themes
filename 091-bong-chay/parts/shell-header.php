<?php
defined('ABSPATH') || exit;
?>
<header class="s178-pennant">
    <div class="s178-pennant-in">
        <?php echo s178_brand(); ?>
        <div class="s178-pennant-menu" id="s178-menulist">
            <?php echo s178_nav('main', 's178-pennant-main', 'Menu chính'); ?>
            <?php echo s178_nav('top', 's178-pennant-minor', 'Liên kết phụ'); ?>
        </div>
        <?php echo s178_menu_button('s178-menulist'); ?>
    </div>
</header>
