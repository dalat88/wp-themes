<?php
defined('ABSPATH') || exit;
echo kzhn_shell_bar();
?>
<header class="kzhn-high"><?php echo kzhn_shell_toggle() . kzhn_logo('kzhn-high-emblem') . kzhn_shell_find() . kzhn_shell_tools(); ?></header>
<div class="kzhn-navbar"><?php echo kzhn_shell_nav(false); ?></div>
<?php
echo kzhn_shell_rail();
