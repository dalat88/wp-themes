<?php
defined( 'ABSPATH' ) || exit;
?>
<header class="bds-high"><div class="bds-high-inward"><?php echo bds_shell_toggle() . bds_logo( 'bds-high-trademark' ) . bds_shell_find() . bds_shell_tools(); ?></div><div class="bds-navbar"><div class="bds-navbar-inward"><?php echo bds_shell_nav(); ?><nav class="bds-navbar-further" aria-label="Liên kết nhanh"><?php echo bds_menu_links( 'top' ); ?></nav></div></div></header>
<?php
echo bds_shell_rail();
