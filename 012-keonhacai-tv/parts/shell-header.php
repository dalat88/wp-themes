<?php
defined('ABSPATH') || exit;
?>
<header class="knt-apex"><div class="knt-apex-inner"><?php echo knt_shell_toggle() . knt_logo('knt-apex-trademark'); ?><nav class="knt-apex-anchors" aria-label="Liên kết nhanh"><?php echo knt_menu_links('top'); ?></nav><?php echo knt_shell_find() . knt_shell_tools(); ?></div><div class="knt-chan"><?php echo knt_shell_nav(true); ?></div></header>
<?php
echo knt_shell_rail();
