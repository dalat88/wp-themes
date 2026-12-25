<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$region_key = get_query_var( 'xoso_region' );
$province   = get_query_var( 'xoso_province' );
$view       = get_query_var( 'xoso_view' );
$regions    = generate_xoso_regions();
$provinces  = generate_xoso_provinces();
$label      = isset( $provinces[ $region_key ][ $province ] ) ? $provinces[ $region_key ][ $province ] : '';
$shortcode  = isset( $regions[ $region_key ]['shortcode'] ) ? $regions[ $region_key ]['shortcode'] : '';
$archive    = 'province' === $view ? generate_xoso_get_province_archive( $province ) : null;

get_header();
?>
	<div id="primary" class="content-area">
		<main id="main" class="site-main"><?php do_action( 'generate_before_main_content' ); ?>
			<article class="xp-route-page inside-article">
				<div class="xp-api-output">
					<?php generate_xoso_render_trial_nav( $view, $region_key, $province ); ?>
					<?php if ( 'province' === $view ) : ?>
						<?php if ( is_wp_error( $archive ) ) : ?>
							<div class="xp-live-error"><strong>Chưa tải được kết quả tỉnh.</strong><span><?php echo esc_html( $archive->get_error_message() ); ?></span></div>
						<?php else : ?>
							<?php if ( ! empty( $archive['stale'] ) ) : ?><p class="xp-route-meta"><strong>Đang dùng bản dữ liệu lưu gần nhất do nguồn trực tiếp tạm gián đoạn.</strong></p><?php endif; ?>
							<?php generate_xoso_render_province_archive( $region_key, $province, $label, $archive['data'] ); ?>
						<?php endif; ?>
					<?php elseif ( 'du-doan' === $view ) : ?>
						<?php $prediction_archive = generate_xoso_get_province_archive( $province ); ?>
						<?php if ( is_wp_error( $prediction_archive ) ) : ?>
							<div class="xp-live-error"><strong>Chưa tải được dữ liệu dự đoán.</strong><span><?php echo esc_html( $prediction_archive->get_error_message() ); ?></span></div>
						<?php else : ?>
							<?php if ( ! empty( $prediction_archive['stale'] ) ) : ?><p class="xp-route-meta"><strong>Phân tích đang dùng bản dữ liệu lưu gần nhất.</strong></p><?php endif; ?>
							<?php generate_xoso_render_province_prediction( $region_key, $province, $label, $prediction_archive['data'] ); ?>
						<?php endif; ?>
					<?php elseif ( 'lo-gan' === $view ) : ?>
						<?php generate_xoso_render_stats_page( 'lo-gan', $province ); ?>
					<?php else : ?>
						<p class="xp-route-meta"><strong><?php echo esc_html( $shortcode ); ?></strong><span aria-hidden="true">•</span><?php echo esc_html( $label ); ?></p>
						<div class="xp-data-placeholder"><p>Khu vực công cụ xổ số tỉnh đang được chuẩn bị.</p></div>
					<?php endif; ?>
				</div>
			</article>
		<?php Xoso_Master::date_navigation(); ?></main>
	</div>
<?php
generate_xoso_finish_api_layout();
get_footer();
