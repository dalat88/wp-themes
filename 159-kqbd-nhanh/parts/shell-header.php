<?php
defined('ABSPATH') || exit;
echo kzna_shell_bar();
?>
<header class="kzna-high"><?php echo kzna_shell_toggle() . kzna_logo('kzna-high-logotype') . kzna_shell_find() . kzna_shell_tools(); ?></header>
<div class="kzna-navbar"><?php echo kzna_shell_nav(true); ?></div>
<?php
echo kzna_shell_rail();
