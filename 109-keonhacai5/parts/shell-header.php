<?php
defined( 'ABSPATH' ) || exit;
?>
<header class="knm-upper"><div class="knm-upper-inlay"><?php echo knm_shell_toggle() . knm_logo( 'knm-upper-trademark' ) . knm_shell_find() . knm_shell_tools(); ?></div><div class="knm-navline"><div class="knm-navline-inlay"><?php echo knm_shell_nav(); ?><nav class="knm-navline-showall" aria-label="Liên kết nhanh"><?php echo knm_menu_links( 'top' ); ?></nav></div></div></header>
<?php
echo knm_shell_rail();
