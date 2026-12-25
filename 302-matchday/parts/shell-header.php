<?php
defined('ABSPATH') || exit;
echo md_shell_bar();
?>
<header class="md-dock"><div class="md-high"><?php echo md_shell_toggle() . md_logo('md-high-logotype') . md_shell_nav() . md_shell_find() . md_shell_tools(); ?></div></header>
<?php
echo md_shell_rail();
