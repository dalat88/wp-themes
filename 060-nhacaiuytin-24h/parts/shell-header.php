<?php
defined('ABSPATH') || exit;
?>
<header class="nch-upper"><div class="nch-upper-inset"><?php echo nch_shell_toggle() . nch_logo('nch-upper-logotype') . nch_shell_nav() . nch_shell_find() . nch_shell_tools(); ?></div></header>
<div class="nch-thread"><div class="nch-thread-inset"><time datetime="<?php echo esc_attr(nch_today('Y-m-d')); ?>"><?php echo esc_html(nch_date_label(nch_today())); ?></time><nav aria-label="Liên kết nhanh"><?php echo nch_menu_links('top'); ?></nav></div></div>
<?php
echo nch_shell_rail();
