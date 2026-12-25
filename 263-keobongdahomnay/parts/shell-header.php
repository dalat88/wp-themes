<?php
defined( 'ABSPATH' ) || exit;
?>
<header class="kbh-apex"><div class="kbh-apex-inlay"><?php echo kbh_shell_toggle() . kbh_logo( 'kbh-apex-badge' ) . kbh_shell_find() . kbh_shell_tools(); ?></div><div class="kbh-menuline"><div class="kbh-menuline-inlay"><?php echo kbh_shell_nav(); ?><nav class="kbh-menuline-rest" aria-label="Liên kết nhanh"><?php echo kbh_menu_links( 'top' ); ?></nav></div></div></header>
<?php
echo kbh_shell_rail();
