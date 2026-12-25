<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="skn-ending">
    <div class="skn-ending-inlay">
        <div class="skn-ending-house"><?php echo skn_logo( 'skn-ending-badge' ); ?><p><?php echo esc_html( skn_design( 'footer_about' ) ); ?></p></div>
        <div class="skn-ending-lanes"><?php echo skn_shell_foot_cols(); ?></div>
        <?php echo skn_shell_social() . skn_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo skn_shell_tabbar( array( 'home' => 'Đối chiếu', 'compare' => 'Nguồn', 'odds' => 'Theo ngày', 'live' => 'Tỷ số' ) );
