<?php
defined( 'ABSPATH' ) || exit;
?>
<header class="skn-summit"><div class="skn-summit-inlay"><?php echo skn_shell_toggle() . skn_logo( 'skn-summit-badge' ) . skn_shell_find() . skn_shell_tools(); ?></div><div class="skn-navband"><div class="skn-navband-inlay"><?php echo skn_shell_nav(); ?><nav class="skn-navband-rest" aria-label="Liên kết nhanh"><?php echo skn_menu_links( 'top' ); ?></nav></div></div></header>
<?php
echo skn_shell_rail();
