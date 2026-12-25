<?php
defined('ABSPATH') || exit;

?>
<header class="kzhi-apex"><?php echo kzhi_shell_toggle() . kzhi_logo('kzhi-apex-symbol') . kzhi_shell_find() . kzhi_shell_tools(); ?></header>
<div class="kzhi-navbar"><?php echo kzhi_shell_nav(false); ?></div>
<?php
echo kzhi_shell_rail();
