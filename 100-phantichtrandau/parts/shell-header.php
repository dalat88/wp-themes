<?php
defined('ABSPATH') || exit;
?>
<header class="s234-folio">
    <div class="s234-folio-rule" aria-hidden="true"></div>
    <div class="s234-folio-in">
        <?php echo s234_brand(); ?>
        <div class="s234-folio-index" id="s234-menulist">
            <?php echo s234_nav('main', 's234-folio-nav', 'Menu chính'); ?>
            <?php echo s234_nav('top', 's234-folio-side', 'Liên kết phụ'); ?>
        </div>
        <?php echo s234_menu_button(); ?>
    </div>
</header>
