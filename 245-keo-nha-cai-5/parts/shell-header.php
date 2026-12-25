<?php
defined( 'ABSPATH' ) || exit;
?>
<header class="kni-apex"><div class="kni-apex-within"><?php echo kni_shell_toggle() . kni_logo( 'kni-apex-trademark' ) . kni_shell_find() . kni_shell_tools(); ?></div><div class="kni-menuline"><div class="kni-menuline-within"><?php echo kni_shell_nav(); ?><nav class="kni-menuline-rest" aria-label="Liên kết nhanh"><?php echo kni_menu_links( 'top' ); ?></nav></div></div></header>
<?php
echo kni_shell_rail();
