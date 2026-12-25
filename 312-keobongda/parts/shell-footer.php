<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="kbo-ending">
    <div class="kbo-ending-within">
        <div class="kbo-ending-lineitem">
            <div class="kbo-ending-emblem"><?php echo kbo_logo( 'kbo-ending-crestmark' ); ?><p><?php echo esc_html( kbo_design( 'footer_about' ) ); ?></p><?php echo kbo_shell_social(); ?></div>
            <div class="kbo-ending-lanes"><?php echo kbo_shell_foot_cols(); ?></div>
        </div>
        <?php echo kbo_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo kbo_shell_tabbar( array( 'home' => 'Theo giải', 'odds' => 'Hôm nay', 'inplay' => 'Đang đá', 'leagues' => 'Giải' ) );
