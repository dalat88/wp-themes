<?php
defined('ABSPATH') || exit;

?>
<header class="bdtv-upper"><?php echo bdtv_shell_toggle() . bdtv_logo('bdtv-upper-symbol') . bdtv_shell_find() . bdtv_shell_tools(); ?></header>
<div class="bdtv-navbar"><?php echo bdtv_shell_nav(true); ?></div>
<?php
echo bdtv_shell_rail();
