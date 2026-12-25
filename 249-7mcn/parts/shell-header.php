<?php
defined( 'ABSPATH' ) || exit;
?>
<header class="mcn-high"><div class="mcn-high-inset"><?php echo mcn_shell_toggle() . mcn_logo( 'mcn-high-badge' ) . mcn_shell_find() . mcn_shell_tools(); ?></div><div class="mcn-menurow"><div class="mcn-menurow-inset"><?php echo mcn_shell_nav(); ?><nav class="mcn-menurow-rest" aria-label="Liên kết nhanh"><?php echo mcn_menu_links( 'top' ); ?></nav></div></div></header>
<?php
echo mcn_shell_rail();
