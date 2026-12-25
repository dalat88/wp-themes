<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="lde-bedrock">
    <p class="lde-bedrock-belt">Không ghi số · Không nhận cược · Không đoán số kỳ tới · 18+</p>
    <div class="lde-bedrock-inlay">
        <div class="lde-bedrock-lineitem">
            <div class="lde-bedrock-maker"><?php echo lde_logo( 'lde-bedrock-emblem' ); ?><p><?php echo esc_html( lde_design( 'footer_about' ) ); ?></p><?php echo lde_shell_social(); ?></div>
            <div class="lde-bedrock-pillars"><?php echo lde_shell_foot_cols(); ?></div>
        </div>
        <?php echo lde_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo lde_shell_tabbar( array(
	'home' => 'Hôm nay',
	'lottery' => 'Kết quả',
	'lotstats' => 'Thống kê',
	'live' => 'Tỷ số'
) );
