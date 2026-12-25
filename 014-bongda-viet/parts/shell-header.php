<?php
defined('ABSPATH') || exit;
echo bdvn_shell_bar();
?>
<header class="bdvn-apex"><?php echo bdvn_shell_toggle() . bdvn_logo('bdvn-apex-logotype') . bdvn_shell_find() . bdvn_shell_tools(); ?></header>
<div class="bdvn-navbar"><?php echo bdvn_shell_nav(true); ?></div>
<?php
echo bdvn_shell_rail();
