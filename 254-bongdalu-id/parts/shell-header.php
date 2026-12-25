<?php
defined('ABSPATH') || exit;
echo blu_shell_bar();
?>
<header class="blu-high"><?php echo blu_shell_toggle() . blu_logo('blu-high-logotype') . blu_shell_find() . blu_shell_tools(); ?></header>
<div class="blu-navbar"><?php echo blu_shell_nav(true); ?></div>
<?php
echo blu_shell_rail();
