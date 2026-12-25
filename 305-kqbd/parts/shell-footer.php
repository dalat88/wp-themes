<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="kqb-closing">
    <p class="kqb-closing-stripe">Kết quả ghi theo giờ Việt Nam, cập nhật sau tiếng còi cuối trận</p>
    <div class="kqb-closing-inlay">
        <div class="kqb-closing-tier">
            <div class="kqb-closing-identity"><?php echo kqb_logo( 'kqb-closing-symbol' ); ?><p><?php echo esc_html( kqb_design( 'footer_about' ) ); ?></p><nav class="kqb-closing-quick" aria-label="Liên kết nhanh"><?php echo kqb_menu_links( 'top' ); ?></nav><?php echo kqb_shell_social(); ?></div>
            <div class="kqb-closing-lanes"><?php echo kqb_shell_foot_cols(); ?></div>
        </div>
        <?php echo kqb_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo kqb_shell_tabbar( array(
	'home' => 'Kết quả',
	'live' => 'Đang đá',
	'fixtures' => 'Sắp tới',
	'standings' => 'Bảng điểm'
) );
