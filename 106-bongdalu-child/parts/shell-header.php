<?php
defined('ABSPATH') || exit;
echo bdl_shell_rail();
?>
<header class="bdl-summit">
    <?php echo bdl_shell_toggle() . bdl_logo('bdl-summit-emblem') . bdl_shell_find(); ?>
    <nav class="bdl-summit-pointers" aria-label="Liên kết nhanh"><?php echo bdl_menu_links('top'); ?></nav>
    <?php echo bdl_shell_tools(); ?>
</header>
