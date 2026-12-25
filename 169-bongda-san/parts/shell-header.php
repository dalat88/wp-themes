<?php
defined('ABSPATH') || exit;
echo bzsa_shell_bar();
?>
<header class="bzsa-apex"><?php echo bzsa_shell_toggle() . bzsa_logo('bzsa-apex-badge') . bzsa_shell_find() . bzsa_shell_tools(); ?></header>
<div class="bzsa-navbar"><?php echo bzsa_shell_nav(false); ?></div>
<?php
echo bzsa_shell_rail();
