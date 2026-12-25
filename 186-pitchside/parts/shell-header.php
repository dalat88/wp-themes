<?php
defined('ABSPATH') || exit;
?>
<header class="ps-upper"><?php echo ps_shell_toggle() . ps_logo('ps-upper-symbol') . ps_shell_nav(true) . ps_shell_find() . ps_shell_tools(); ?></header>
<?php
echo ps_shell_leagues() . ps_shell_rail();
