<?php
defined( 'ABSPATH' ) || exit;
?>
<header class="kna-upper"><div class="kna-upper-inner"><?php echo kna_shell_toggle(); ?><?php echo kna_shell_find(); ?><?php echo kna_logo( 'kna-upper-crestmark' ); ?><div class="kna-upper-end"><?php echo kna_shell_tools(); ?></div></div><div class="kna-navband"><div class="kna-navband-inner"><?php echo kna_shell_nav(); ?></div></div></header>
<?php
echo kna_shell_rail();
