<?php
defined('ABSPATH') || exit;
?>
<header class="ncb-summit"><div class="ncb-summit-inset"><?php echo ncb_shell_toggle(); ?><p class="ncb-issue"><b><?php echo esc_html(ncb_date_label(ncb_today())); ?></b><?php echo ncb_menu_links('top'); ?></p><?php echo ncb_logo('ncb-summit-trademark') . ncb_shell_find() . ncb_shell_tools(); ?></div></header>
<div class="ncb-choices"><?php echo ncb_shell_nav(); ?></div>
<?php
echo ncb_shell_rail();
