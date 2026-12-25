<?php
defined( 'ABSPATH' ) || exit;
?>
<header class="bdp-high"><div class="bdp-high-inward"><?php echo bdp_shell_toggle() . bdp_logo( 'bdp-high-logotype' ) . bdp_shell_find() . bdp_shell_tools(); ?></div><div class="bdp-navband"><div class="bdp-navband-inward"><?php echo bdp_shell_nav(); ?><nav class="bdp-navband-rest" aria-label="Liên kết nhanh"><?php echo bdp_menu_links( 'top' ); ?></nav></div></div></header>
<?php
echo bdp_shell_rail();
