<?php
defined('ABSPATH') || exit;
echo bdhn_shell_bar();
?>
<header class="bdhn-summit"><?php echo bdhn_shell_toggle() . bdhn_logo('bdhn-summit-crestmark') . bdhn_shell_find() . bdhn_shell_tools(); ?></header>
<div class="bdhn-navbar"><?php echo bdhn_shell_nav(false); ?></div>
<?php
echo bdhn_shell_rail();
