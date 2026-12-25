<?php
defined( 'ABSPATH' ) || exit;
?>
<header class="kbo-high"><div class="kbo-high-within"><?php echo kbo_shell_toggle() . kbo_logo( 'kbo-high-crestmark' ) . kbo_shell_find() . kbo_shell_tools(); ?></div><div class="kbo-menuline"><div class="kbo-menuline-within"><?php echo kbo_shell_nav(); ?><nav class="kbo-menuline-rest" aria-label="Liên kết nhanh"><?php echo kbo_menu_links( 'top' ); ?></nav></div></div></header>
<?php
echo kbo_shell_rail();
