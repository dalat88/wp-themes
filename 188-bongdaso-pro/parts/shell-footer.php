<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="bdp-basement">
    <p class="bdp-basement-stripe">Số đếm từ các trận đã kết thúc trong mùa · Không phải dự báo</p>
    <div class="bdp-basement-inward">
        <div class="bdp-basement-tier">
            <div class="bdp-basement-identity"><?php echo bdp_logo( 'bdp-basement-logotype' ); ?><p><?php echo esc_html( bdp_design( 'footer_about' ) ); ?></p><?php echo bdp_shell_social(); ?></div>
            <div class="bdp-basement-stacks"><?php echo bdp_shell_foot_cols(); ?></div>
        </div>
        <?php echo bdp_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo bdp_shell_tabbar( array( 'home' => 'Chỉ số', 'trends' => 'Giải', 'scorers' => 'Ghi bàn', 'live' => 'Tỷ số' ) );
