<?php
defined('ABSPATH') || exit;

?>
<header class="bzar-apex"><?php echo bzar_shell_toggle() . bzar_logo('bzar-apex-logotype') . bzar_shell_find() . bzar_shell_tools(); ?></header>
<div class="bzar-navbar"><?php echo bzar_shell_nav(true); ?></div>
<?php
echo bzar_shell_rail();
