<?php
defined( 'ABSPATH' ) || exit;
?>
<header class="kbl-apex"><div class="kbl-apex-within"><?php echo kbl_shell_toggle(); ?><p class="kbl-apex-date"><b><?php echo esc_html( kbl_date_label( kbl_today() ) ); ?></b>Giờ Việt Nam (GMT+7)</p><?php echo kbl_logo( 'kbl-apex-badge' ); ?><div class="kbl-apex-end"><?php echo kbl_shell_find() . kbl_shell_tools(); ?></div></div><div class="kbl-menuline"><div class="kbl-menuline-within"><?php echo kbl_shell_nav(); ?></div></div></header>
<?php
echo kbl_shell_rail();
