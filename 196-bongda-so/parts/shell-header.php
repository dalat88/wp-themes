<?php
defined('ABSPATH') || exit;

?>
<header class="bdso-summit"><?php echo bdso_shell_toggle() . bdso_shell_find() . bdso_logo('bdso-summit-logotype') . bdso_shell_tools(); ?></header>
<div class="bdso-navbar"><?php echo bdso_shell_nav(true); ?></div>
<?php
echo bdso_shell_rail();
