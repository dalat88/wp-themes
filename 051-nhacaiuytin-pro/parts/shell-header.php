<?php
defined('ABSPATH') || exit;
echo ncp_shell_rail();
?>
<header class="ncp-summit"><?php echo ncp_shell_toggle() . ncp_logo('ncp-summit-symbol') . ncp_shell_find(); ?><nav class="ncp-summit-shortcuts" aria-label="Liên kết nhanh"><?php echo ncp_menu_links('top'); ?></nav><?php echo ncp_shell_tools(); ?></header>
