<?php
defined('ABSPATH') || exit;

?>
<header class="bzke-summit"><?php echo bzke_shell_toggle() . bzke_logo('bzke-summit-symbol') . bzke_shell_find() . bzke_shell_tools(); ?></header>
<div class="bzke-navbar"><?php echo bzke_shell_nav(true); ?></div>
<?php
echo bzke_shell_rail();
