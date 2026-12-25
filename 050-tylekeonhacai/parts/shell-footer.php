<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="tln-underside">
    <div class="tln-underside-within">
        <div class="tln-underside-house"><?php echo tln_logo( 'tln-underside-logotype' ); ?><p><?php echo esc_html( tln_design( 'footer_about' ) ); ?></p></div>
        <div class="tln-underside-lanes"><?php echo tln_shell_foot_cols(); ?></div>
        <?php echo tln_shell_social() . tln_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo tln_shell_tabbar( array( 'home' => 'Ma trận', 'odds' => 'Hôm nay', 'inplay' => 'Trực tiếp', 'moves' => 'Đổi' ) );
