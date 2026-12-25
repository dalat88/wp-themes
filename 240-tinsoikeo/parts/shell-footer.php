<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="tsk-floor">
    <div class="tsk-floor-within">
        <div class="tsk-floor-listrow">
            <div class="tsk-floor-house"><?php echo tsk_logo( 'tsk-floor-emblem' ); ?><p><?php echo esc_html( tsk_design( 'footer_about' ) ); ?></p><nav class="tsk-floor-quick" aria-label="Liên kết nhanh"><?php echo tsk_menu_links( 'top' ); ?></nav><?php echo tsk_shell_social(); ?></div>
            <div class="tsk-floor-verticals"><?php echo tsk_shell_foot_cols(); ?></div>
        </div>
        <?php echo tsk_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo tsk_shell_tabbar( array( 'home' => 'Trang nhất', 'news' => 'Tin', 'odds' => 'Bảng kèo', 'live' => 'Tỷ số' ) );
