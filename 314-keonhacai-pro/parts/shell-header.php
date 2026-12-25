<?php
defined('ABSPATH') || exit;
?>
<header class="knp-high"><div class="knp-high-inlay"><?php echo knp_shell_toggle() . knp_logo('knp-high-logotype') . knp_shell_find() . knp_shell_tools(); ?></div></header>
<div class="knp-slabs-route"><?php echo knp_shell_nav(true); ?></div>
<?php
echo knp_shell_bar() . knp_shell_rail();
