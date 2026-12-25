<?php
defined('ABSPATH') || exit;
echo bzvo_shell_bar();
?>
<header class="bzvo-upper"><?php echo bzvo_shell_toggle() . bzvo_logo('bzvo-upper-logotype') . bzvo_shell_find() . bzvo_shell_tools(); ?></header>
<div class="bzvo-navbar"><?php echo bzvo_shell_nav(true); ?></div>
<?php
echo bzvo_shell_rail();
