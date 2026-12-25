<?php
defined('ABSPATH') || exit;
?>
<header class="s146-lintel">
    <div class="s146-lintel-in">
        <?php echo s146_brand(); ?>
        <div class="s146-lintel-nav" id="s146-choices">
            <?php echo s146_nav('main', 's146-court', 'Mục chính'); ?>
            <?php echo s146_nav('top', 's146-yard', 'Về trang'); ?>
        </div>
        <?php echo s146_menu_button('s146-choices'); ?>
    </div>
</header>
