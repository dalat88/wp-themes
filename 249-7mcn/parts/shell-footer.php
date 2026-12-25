<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="mcn-underside">
    <div class="mcn-underside-inset">
        <div class="mcn-underside-identity"><?php echo mcn_logo( 'mcn-underside-badge' ); ?><p><?php echo esc_html( mcn_design( 'footer_about' ) ); ?></p></div>
        <div class="mcn-underside-verticals"><?php echo mcn_shell_foot_cols(); ?></div>
        <?php echo mcn_shell_social() . mcn_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo mcn_shell_tabbar( array( 'home' => 'Trung tâm', 'live' => 'Tỷ số', 'odds' => 'Tỷ lệ', 'standings' => 'BXH' ) );
