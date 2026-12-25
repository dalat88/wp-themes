<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="kql-underside">
    <div class="kql-underside-inner">
        <div class="kql-underside-tier">
            <div class="kql-underside-maker"><?php echo kql_logo( 'kql-underside-trademark' ); ?><p><?php echo esc_html( kql_design( 'footer_about' ) ); ?></p><nav class="kql-underside-quick" aria-label="Liên kết nhanh"><?php echo kql_menu_links( 'top' ); ?></nav><?php echo kql_shell_social(); ?></div>
            <div class="kql-underside-lanes"><?php echo kql_shell_foot_cols(); ?></div>
        </div>
        <?php echo kql_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo kql_shell_tabbar( array(
	'home' => 'Tường',
	'live' => 'Trực tuyến',
	'results' => 'Theo ngày',
	'standings' => 'BXH'
) );
