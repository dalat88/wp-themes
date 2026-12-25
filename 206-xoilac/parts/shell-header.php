<?php
defined( 'ABSPATH' ) || exit;
?>
<header class="xlc-upper"><div class="xlc-upper-inbox"><?php echo xlc_shell_toggle() . xlc_logo( 'xlc-upper-symbol' ) . xlc_shell_find() . xlc_shell_tools(); ?></div><div class="xlc-menurow"><div class="xlc-menurow-inbox"><?php echo xlc_shell_nav(); ?><nav class="xlc-menurow-others" aria-label="Liên kết nhanh"><?php echo xlc_menu_links( 'top' ); ?></nav></div></div></header>
<?php
echo xlc_shell_rail();
