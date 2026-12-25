<?php
defined('ABSPATH') || exit;
?>
<header class="tlh-high"><div class="tlh-high-inward"><?php echo tlh_shell_toggle() . tlh_logo('tlh-high-logotype') . tlh_shell_find() . tlh_shell_tools(); ?></div><div class="tlh-dayrow"><div class="tlh-dayrow-inward"><?php echo tlh_shell_nav(); ?><nav class="tlh-dayrow-others" aria-label="Liên kết nhanh"><?php echo tlh_menu_links('top'); ?></nav></div></div></header>
<?php
echo tlh_shell_rail();
