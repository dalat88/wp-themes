<?php
defined( 'ABSPATH' ) || exit;
?>
<header class="ccp-summit"><div class="ccp-summit-within"><?php echo ccp_shell_toggle() . ccp_logo( 'ccp-summit-logotype' ) . ccp_shell_find() . ccp_shell_tools(); ?></div><div class="ccp-navband"><div class="ccp-navband-within"><?php echo ccp_shell_nav(); ?><nav class="ccp-navband-further" aria-label="Liên kết nhanh"><?php echo ccp_menu_links( 'top' ); ?></nav></div></div></header>
<?php
echo ccp_shell_rail();
