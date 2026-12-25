<?php
defined( 'ABSPATH' ) || exit;
?>
<header class="ccb-apex"><div class="ccb-apex-inlay"><?php echo ccb_shell_toggle() . ccb_logo( 'ccb-apex-crestmark' ) . ccb_shell_find() . ccb_shell_tools(); ?></div><div class="ccb-navline"><div class="ccb-navline-inlay"><?php echo ccb_shell_nav(); ?><nav class="ccb-navline-others" aria-label="Liên kết nhanh"><?php echo ccb_menu_links( 'top' ); ?></nav></div></div></header>
<?php
echo ccb_shell_rail();
