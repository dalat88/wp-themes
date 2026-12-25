<?php
defined('ABSPATH') || exit;
?>
<header class="s271-gate">
    <div class="s271-gate-row">
        <?php echo s271_brand(); ?>
        <?php echo s271_nav('top', 's271-gate-minor', 'Liên kết phụ'); ?>
        <?php echo s271_menu_button(); ?>
    </div>
    <div class="s271-gate-panel" id="s271-choices">
        <?php echo s271_nav('main', 's271-gate-nav', 'Menu chính'); ?>
    </div>
</header>
