<?php
defined('ABSPATH') || exit;
?>
<header class="s136-string">
    <div class="s136-string-in">
        <?php echo s136_brand(); ?>
        <div class="s136-string-hang" id="s136-choices">
            <?php echo s136_nav('main', 's136-string-main', 'Menu chính'); ?>
            <?php echo s136_nav('top', 's136-string-more', 'Liên kết phụ'); ?>
        </div>
        <?php echo s136_menu_button('s136-choices'); ?>
    </div>
</header>
