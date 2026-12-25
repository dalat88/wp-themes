<?php
defined('ABSPATH') || exit;

?>
<header class="bdhh-upper"><?php echo bdhh_shell_toggle() . bdhh_logo('bdhh-upper-logotype') . bdhh_shell_find() . bdhh_shell_tools(); ?></header>
<div class="bdhh-navbar"><?php echo bdhh_shell_nav(false); ?></div>
<?php
echo bdhh_shell_rail();
