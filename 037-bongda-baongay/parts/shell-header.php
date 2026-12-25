<?php
defined('ABSPATH') || exit;

?>
<header class="bzba-upper"><?php echo bzba_shell_toggle() . bzba_logo('bzba-upper-crestmark') . bzba_shell_find() . bzba_shell_tools(); ?></header>
<div class="bzba-navbar"><?php echo bzba_shell_nav(false); ?></div>
<?php
echo bzba_shell_rail();
