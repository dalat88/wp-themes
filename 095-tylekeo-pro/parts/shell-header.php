<?php
defined('ABSPATH') || exit;
?>
<header class="tlp-apex"><div class="tlp-apex-inset"><?php echo tlp_shell_toggle() . tlp_logo('tlp-apex-symbol'); ?><p class="tlp-apex-date"><?php echo esc_html(tlp_date_label(tlp_today())); ?> <span>GMT+7</span></p><nav class="tlp-apex-anchors" aria-label="Liên kết nhanh"><?php echo tlp_menu_links('top'); ?></nav><?php echo tlp_shell_find() . tlp_shell_tools(); ?></div><div class="tlp-sheets"><?php echo tlp_shell_nav(); ?></div></header>
<?php
echo tlp_shell_rail();
