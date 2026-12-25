<?php
defined('ABSPATH') || exit;
?>
<header class="knl-summit"><div class="knl-summit-inner"><?php echo knl_shell_toggle() . knl_logo('knl-summit-logotype'); ?><nav class="knl-summit-urls" aria-label="Liên kết nhanh"><?php echo knl_menu_links('top'); ?></nav><?php echo knl_shell_find() . knl_shell_tools(); ?></div></header>
<div class="knl-lateral"><?php echo knl_shell_nav(true); ?></div>
<?php
echo knl_shell_rail();
