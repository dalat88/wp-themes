<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$weekday = generate_xoso_current_weekday_archive_key();
$result  = generate_xoso_get_weekday_archive( $weekday );
get_header();
?>
<div id="primary" class="content-area"><main id="main" class="site-main"><?php do_action( 'generate_before_main_content' ); ?><article class="xp-route-page inside-article"><div class="xp-api-output">
	<?php if ( is_wp_error( $result ) ) : ?>
		<div class="xp-live-error"><strong>Chưa tải được xổ số theo thứ.</strong><span><?php echo esc_html( $result->get_error_message() ); ?></span></div>
	<?php else : ?>
		<?php if ( ! empty( $result['stale'] ) ) : ?><p class="xp-route-meta"><strong>Đang dùng bản dữ liệu lưu gần nhất do nguồn trực tiếp tạm gián đoạn.</strong></p><?php endif; ?>
		<?php generate_xoso_render_weekday_archive( $weekday, $result['data'] ); ?>
	<?php endif; ?>
</div></article><?php Xoso_Master::date_navigation(); ?></main></div>
<?php generate_xoso_finish_api_layout(); get_footer();
