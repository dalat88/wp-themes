<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$kind = get_query_var( 'xs40_kind' );
$type = get_query_var( 'xs40_type' );
$scope = get_query_var( 'xs40_scope' );
?>
<div id="primary" class="content-area"><main id="main" class="site-main"><?php do_action( 'generate_before_main_content' ); ?><article class="inside-article xp-s40"><h1><?php echo esc_html( Xoso_Statistics40::title() ); ?></h1>
<?php
if ( $kind === 'hub' || $kind === 'directory' ) {
	xs40_directory( $type );
} else {
	xs40_render( $type, $scope, $kind );
}
?>
</article></main></div><?php
generate_xoso_finish_api_layout();
get_footer();
?>
