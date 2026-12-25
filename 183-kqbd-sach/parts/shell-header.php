<?php
defined('ABSPATH') || exit;

?>
<header class="kzsa-summit"><?php echo kzsa_shell_toggle() . kzsa_logo('kzsa-summit-symbol') . kzsa_shell_find() . kzsa_shell_tools(); ?></header>
<div class="kzsa-navbar"><?php echo kzsa_shell_nav(true); ?></div>
<?php
echo kzsa_shell_rail();
