<?php
defined('ABSPATH') || exit;
echo bdli_shell_bar();
?>
<header class="bdli-high"><?php echo bdli_shell_toggle() . bdli_logo('bdli-high-trademark') . bdli_shell_find() . bdli_shell_tools(); ?></header>
<div class="bdli-navbar"><?php echo bdli_shell_nav(false); ?></div>
<?php
echo bdli_shell_rail();
