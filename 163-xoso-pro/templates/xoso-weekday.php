<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$region_key = get_query_var( 'xoso_region' );
$weekday_slug = sanitize_key( get_query_var( 'xoso_weekday' ) );
$weekday    = generate_xoso_weekday_label( $weekday_slug );
$regions    = generate_xoso_regions();
$region     = isset( $regions[ $region_key ] ) ? $regions[ $region_key ] : array();
$result     = generate_xoso_get_region_archive( $region_key );

get_header();
?>
	<div id="primary" class="content-area">
		<main id="main" class="site-main"><?php do_action( 'generate_before_main_content' ); ?>
			<article class="xp-route-page inside-article">
				<div class="xp-api-output">
					<?php if ( is_wp_error( $result ) ) : ?>
						<div class="xp-live-error"><strong>Chưa tải được kết quả xổ số.</strong><span><?php echo esc_html( $result->get_error_message() ); ?></span></div>
					<?php else : ?>
						<?php generate_xoso_render_region_archive( $region_key, $result['data'], $weekday_slug ); ?>
					<?php endif; ?>
				</div>
			</article>
		<?php Xoso_Master::date_navigation(); ?></main>
	</div>
<?php
generate_xoso_finish_api_layout();
get_footer();
