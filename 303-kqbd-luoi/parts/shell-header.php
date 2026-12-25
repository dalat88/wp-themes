<?php
defined('ABSPATH') || exit;
echo kzlu_shell_bar();
?>
<header class="kzlu-summit"><?php echo kzlu_shell_toggle() . kzlu_logo('kzlu-summit-trademark') . kzlu_shell_find() . kzlu_shell_tools(); ?></header>
<div class="kzlu-navbar"><?php echo kzlu_shell_nav(false); ?></div>
<?php
echo kzlu_shell_rail();
