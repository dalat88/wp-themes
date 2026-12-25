<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$selected_day = xoso_pro_selected_day();
$live = $selected_day ? null : generate_xoso_get_live_data();
$editorial_page = generate_xoso_pillar_page( 'ket-qua-xo-so-247' );
$editorial_id   = get_queried_object_id() ?: ( $editorial_page ? (int) $editorial_page->ID : 0 );
get_header();
?>
	<div id="primary" class="content-area">
		<main id="main" class="site-main"><?php do_action( 'generate_before_main_content' ); ?>
			<article class="xp-home-page inside-article">
				<div class="xp-api-output<?php echo $selected_day ? '' : ' xp-live-results'; ?>" aria-live="polite" aria-busy="false"<?php echo $selected_day ? ' data-xoso-archive-shell' : ''; ?><?php echo $selected_day || is_wp_error( $live ) ? '' : ' data-render-key="' . esc_attr( generate_xoso_live_render_key( $live['data'], $live['stale'] ) ) . '"'; ?>>
					<?php if ( $selected_day ) : ?>
                        <?php xoso_pro_render_selected_results( $selected_day ); ?>
                    <?php elseif ( is_wp_error( $live ) ) : ?>
						<div class="xp-live-error"><strong>Chưa tải được kết quả xổ số.</strong><span><?php echo esc_html( $live->get_error_message() ); ?></span></div>
					<?php else : ?>
						<?php echo generate_xoso_live_home_html( $live['data'], $live['stale'] ); ?>
					<?php endif; ?>
				</div>
			</article>
		<?php xp_chat_section(); ?><?php Xoso_Master::date_navigation(); ?></main>
	</div>
<?php
generate_xoso_finish_api_layout( $editorial_id );
get_footer();
