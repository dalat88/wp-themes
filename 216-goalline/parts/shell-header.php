<?php
defined('ABSPATH') || exit;
echo gl_shell_bar();
?>
<header class="gl-summit"><?php echo gl_shell_toggle() . gl_shell_find() . gl_logo('gl-summit-badge') . gl_shell_tools(); ?></header>
<div class="gl-navline"><?php echo gl_shell_nav(); ?></div>
<?php
echo gl_shell_rail();
