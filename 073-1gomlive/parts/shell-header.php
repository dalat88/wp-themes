<?php
defined('ABSPATH') || exit;
echo gml_shell_rail();
?>
<header class="gml-summit">
    <?php echo gml_shell_toggle() . gml_logo('gml-summit-logotype'); ?>
    <nav class="gml-summit-pointers" aria-label="Liên kết nhanh"><?php echo gml_menu_links('top'); ?></nav>
    <?php echo gml_shell_find() . gml_shell_tools(); ?>
</header>
