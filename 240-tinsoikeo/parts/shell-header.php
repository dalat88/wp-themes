<?php
defined( 'ABSPATH' ) || exit;
?>
<header class="tsk-summit"><div class="tsk-summit-within"><?php echo tsk_shell_toggle(); ?><p class="tsk-summit-date"><b><?php echo esc_html( tsk_date_label( tsk_today() ) ); ?></b>Giờ Việt Nam (GMT+7)</p><?php echo tsk_logo( 'tsk-summit-emblem' ); ?><div class="tsk-summit-end"><?php echo tsk_shell_find() . tsk_shell_tools(); ?></div></div><div class="tsk-navstrip"><div class="tsk-navstrip-within"><?php echo tsk_shell_nav(); ?></div></div></header>
<?php
echo tsk_shell_rail();
