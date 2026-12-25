<?php
defined('ABSPATH') || exit;
echo kzca_shell_bar();
?>
<header class="kzca-apex"><?php echo kzca_shell_toggle() . kzca_logo('kzca-apex-emblem') . kzca_shell_find() . kzca_shell_tools(); ?></header>
<div class="kzca-navbar"><?php echo kzca_shell_nav(true); ?></div>
<?php
echo kzca_shell_rail();
