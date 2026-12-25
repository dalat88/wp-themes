<?php
defined('ABSPATH') || exit;
?>
<header class="tll-high"><div class="tll-high-inward"><?php echo tll_shell_toggle() . tll_logo('tll-high-trademark'); ?><nav class="tll-high-refs" aria-label="Liên kết nhanh"><?php echo tll_menu_links('top'); ?></nav><?php echo tll_shell_find() . tll_shell_tools(); ?></div></header>
<div class="tll-dock"><?php echo tll_shell_nav(true); ?></div>
<?php
echo tll_shell_rail();
