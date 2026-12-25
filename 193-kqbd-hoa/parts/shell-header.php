<?php
defined('ABSPATH') || exit;

?>
<header class="kzho-apex"><?php echo kzho_shell_toggle() . kzho_logo('kzho-apex-logotype') . kzho_shell_find() . kzho_shell_tools(); ?></header>
<div class="kzho-navbar"><?php echo kzho_shell_nav(false); ?></div>
<?php
echo kzho_shell_rail();
