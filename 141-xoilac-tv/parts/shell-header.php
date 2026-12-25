<?php
defined( 'ABSPATH' ) || exit;
?>
<header class="xlt-apex"><div class="xlt-apex-within"><?php echo xlt_shell_toggle() . xlt_logo( 'xlt-apex-emblem' ) . xlt_shell_find() . xlt_shell_tools(); ?></div><div class="xlt-menurow"><div class="xlt-menurow-within"><?php echo xlt_shell_nav(); ?><nav class="xlt-menurow-further" aria-label="Liên kết nhanh"><?php echo xlt_menu_links( 'top' ); ?></nav></div></div></header>
<?php
echo xlt_shell_rail();
