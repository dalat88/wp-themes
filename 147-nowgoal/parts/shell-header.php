<?php
defined('ABSPATH') || exit;
?>
<header class="nwg-apex"><div class="nwg-apex-inward"><?php echo nwg_shell_toggle() . nwg_logo('nwg-apex-logotype'); ?><nav class="nwg-apex-shortcuts" aria-label="Liên kết nhanh"><?php echo nwg_menu_links('top'); ?></nav><?php echo nwg_shell_find() . nwg_shell_tools(); ?></div></header>
<div class="nwg-tabrow"><?php echo nwg_shell_nav(); ?></div>
<?php
echo nwg_shell_leagues() . nwg_shell_rail();
