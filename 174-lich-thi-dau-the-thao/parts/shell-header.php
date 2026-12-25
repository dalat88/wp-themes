<?php
defined('ABSPATH') || exit;
?>
<header class="s197-deck">
    <div class="s197-shellbox s197-deck-row">
        <?php echo s197_brand(); ?>
        <?php echo s197_nav('top', 's197-deck-more', 'Liên kết phụ'); ?>
        <?php echo s197_menu_button('s197-commands'); ?>
    </div>
    <div class="s197-blocks" id="s197-commands">
        <?php echo s197_nav('main', 's197-shellbox s197-blocks-nav', 'Các làn chính'); ?>
    </div>
</header>
