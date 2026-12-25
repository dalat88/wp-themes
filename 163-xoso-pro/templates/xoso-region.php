<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

$region = generate_xoso_current_region_archive_key();
$result = generate_xoso_vietlott_listed( generate_xoso_current_vietlott_game() )
	? array( 'data' => array( 'items' => array() ) )
	: generate_xoso_get_region_archive( $region );

get_header();
?>
<div id="primary" class="content-area"><main id="main" class="site-main"><?php do_action( 'generate_before_main_content' ); ?><article class="xp-route-page inside-article"><div class="xp-api-output">
	<?php if ( is_wp_error( $result ) ) : ?>
		<div class="xp-live-error"><strong>Chưa tải được kết quả xổ số.</strong><span><?php echo esc_html( $result->get_error_message() ); ?></span></div>
	<?php else : ?>
		<?php if ( ! empty( $result['stale'] ) ) : ?><p class="xp-route-meta"><strong>Đang dùng bản dữ liệu lưu gần nhất do nguồn trực tiếp tạm gián đoạn.</strong></p><?php endif; ?>
		<?php generate_xoso_render_region_archive( $region, $result['data'] ); ?>
	<?php endif; ?>
</div></article><?php xp_chat_section(); ?><?php Xoso_Master::date_navigation(); ?></main></div>
<?php generate_xoso_finish_api_layout(); get_footer();
