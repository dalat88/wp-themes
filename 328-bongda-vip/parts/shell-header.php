<?php
defined('ABSPATH') || exit;
echo bzvi_shell_bar();
?>
<header class="bzvi-summit"><?php echo bzvi_shell_toggle() . bzvi_logo('bzvi-summit-crestmark') . bzvi_shell_find() . bzvi_shell_tools(); ?></header>
<div class="bzvi-navbar"><?php echo bzvi_shell_nav(false); ?></div>
<?php
echo bzvi_shell_rail();
