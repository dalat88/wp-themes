<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="tsh-floor">
    <div class="tsh-floor-within">
        <div class="tsh-floor-lineitem">
            <div class="tsh-floor-sign"><?php echo tsh_logo( 'tsh-floor-badge' ); ?><p><?php echo esc_html( tsh_design( 'footer_about' ) ); ?></p><?php echo tsh_shell_social(); ?></div>
            <div class="tsh-floor-colset"><?php echo tsh_shell_foot_cols(); ?></div>
        </div>
        <?php echo tsh_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo tsh_shell_tabbar( array( 'home' => '24 giờ', 'news' => 'Tin', 'odds' => 'Kèo', 'live' => 'Trận' ) );
