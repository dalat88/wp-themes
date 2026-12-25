<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$utility = generate_xoso_current_utility();
get_header();
?>
<div id="primary" class="content-area"><main id="main" class="site-main"><?php do_action( 'generate_before_main_content' ); ?><article class="xp-route-page inside-article"><div class="xp-api-output xp-utilities-page">
	<?php generate_xoso_render_utility_nav( $utility ); ?>
	<?php if ( 'calendar' === $utility ) : generate_xoso_render_lottery_calendar(); ?>
	<?php elseif ( 'print' === $utility ) : generate_xoso_render_print_page(); ?>
	<?php elseif ( 'checker' === $utility ) : generate_xoso_render_result_checker(); ?>
	<?php elseif ( 'embed' === $utility ) : generate_xoso_render_embed_manager(); ?>
	<?php else : ?>
	<section class="xp-utility-index"><header><small>BỘ CÔNG CỤ MIỄN PHÍ</small><h2>Tiện ích xổ số</h2><p>Lịch mở thưởng, in vé dò, dò kết quả và bộ mã nhúng sạch dành cho website đối tác.</p></header><div>
		<a href="<?php echo esc_url( home_url( '/lich-xo-so/' ) ); ?>"><strong>Lịch xổ số</strong><span>Xem đầy đủ lịch quay ba miền theo từng ngày.</span></a>
		<a href="<?php echo esc_url( generate_xoso_page_link( 'in-ve-do' ) ); ?>"><strong>In vé dò</strong><span>In 1, 4 hoặc 6 bảng kết quả trên khổ A4.</span></a>
		<a href="<?php echo esc_url( home_url( '/do-ket-qua/' ) ); ?>"><strong>Dò kết quả</strong><span>Đối chiếu vé với dữ liệu kỳ mới nhất.</span></a>
		<a href="<?php echo esc_url( home_url( '/ma-nhung-xo-so/' ) ); ?>"><strong>Mã nhúng iframe</strong><span>Chèn bảng miền Bắc hoặc đầy đủ từng tỉnh sang web khác.</span></a>
	</div></section>
	<?php endif; ?>
</div></article><?php Xoso_Master::date_navigation(); ?></main></div>
<?php generate_xoso_finish_api_layout(); get_footer();
