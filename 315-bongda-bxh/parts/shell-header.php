<?php
defined('ABSPATH') || exit;
echo bdbh_shell_bar();
?>
<header class="bdbh-upper"><?php echo bdbh_shell_toggle() . bdbh_shell_find() . bdbh_logo('bdbh-upper-logotype') . bdbh_shell_tools(); ?></header>
<div class="bdbh-navbar"><?php echo bdbh_shell_nav(true); ?></div>
<?php
echo bdbh_shell_rail();
