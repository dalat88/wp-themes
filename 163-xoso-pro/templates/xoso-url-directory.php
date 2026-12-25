<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$scope = get_query_var( 'xu_list' );
?>
<div id="primary" class="content-area"><main id="main" class="site-main"><?php do_action( 'generate_before_main_content' ); ?><article class="inside-article"><h1>Danh sách đài xổ số</h1>
<nav aria-label="Chọn miền"><?php
foreach ( Xoso_URLs::regions() as $r ) {
	echo '<a href="' . esc_url( Xoso_URLs::url( 'dai-xs/' . $r ) ) . '">' . esc_html( strtoupper( $r ) ) . '</a> ';
}
?></nav>
<ul><?php
if ( in_array( $scope, array( 'all', 'xsmb' ), true ) ) {
	echo '<li><a href="' . esc_url( Xoso_URLs::url( 'xsmb' ) ) . '">Xổ số miền Bắc</a></li>';
}
foreach ( Xoso_URLs::stations() as $slug => $station ) {
	if ( $scope === 'all' || $scope === $station['region'] ) {
		echo '<li><a href="' . esc_url( Xoso_URLs::url( 'xs-' . $slug ) ) . '">' . esc_html( $station['label'] )
			. '</a></li>';
	}
}
?></ul>
</article><?php Xoso_Master::date_navigation(); ?></main></div><?php
generate_xoso_finish_api_layout();
get_footer();
?>
