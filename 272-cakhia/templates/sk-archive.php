<?php
defined( 'ABSPATH' ) || exit;
$paged = max( 1, (int) get_query_var( 'paged' ) );
$have = [];
foreach ( get_posts( [ 'post_type' => 'post', 'meta_key' => '_ck_fixture', 'numberposts' => -1, 'fields' => 'ids' ] ) as $pid ) {
	$have[ (int) get_post_meta( $pid, '_ck_fixture', true ) ] = $pid;
}
$picks = [];
foreach ( ck_featured( 30, 72 ) as $m ) {
	if ( 'ns' !== ck_state( $m ) ) {
		continue;
	}
	$p = ck_predict( $m );
	if ( $p ) {
		$picks[] = [ $m, $p ];
	}
	if ( count( $picks ) >= 9 ) {
		break;
	}
}
get_header();
?>
<div class="ck-wrap page">
	<?php echo ck_breadcrumb( [ [ 'Soi kèo bóng đá', '' ] ] ); ?>
	<div class="ck-phead"><div>
		<span class="ck-eyebrow">Nhận định · Kèo châu Á · Tài xỉu · Dự đoán tỉ số</span>
		<h1><?php echo esc_html( single_cat_title( '', false ) ); ?> <span class="ck-grad">hôm nay</span></h1>
		<p>Bài soi kèo kết hợp dữ liệu trực tiếp: bảng xếp hạng, phong độ 5 trận, hiệu suất ghi bàn và mô hình xác suất của <?php echo esc_html( ck_brand() ); ?>.</p>
	</div></div>
	<div class="ck-layout">
		<div class="ck-layout-main">
			<?php if ( have_posts() ) : ?>
				<?php echo ck_section_head( 1 === $paged ? 'Bài soi kèo mới nhất' : 'Bài soi kèo – trang ' . $paged, 'Nhận định chi tiết từng trận: phong độ, BXH, kèo châu Á, tài xỉu, tỉ số', '', '', '<i class="ck-ico ck-ico-chart"></i>' ); ?>
				<div class="ck-skgrid ck-big">
					<?php
					while ( have_posts() ) :
						the_post();
						echo ck_sk_card( get_post() );
					endwhile;
					?>
				</div>
				<div class="ck-pager"><?php echo paginate_links( [ 'prev_text' => '‹', 'next_text' => '›' ] ); ?></div>
			<?php else : ?>
				<div class="ck-empty ck-big"><p>Chưa có bài soi kèo nào. Xem kèo dữ liệu tự động bên dưới.</p></div>
			<?php endif; ?>

			<?php if ( $picks && 1 === $paged ) : ?>
				<div class="ck-sec-in">
					<?php echo ck_section_head( 'Kèo dữ liệu tự động', 'Xác suất tính từ BXH & phong độ – cập nhật liên tục', '', '', '<i class="ck-ico ck-ico-chart"></i>' ); ?>
					<div class="ck-pkgrid">
						<?php
						foreach ( $picks as $x ) :
							list( $m, $p ) = $x;
							$link = isset( $have[ $m['id'] ] ) ? get_permalink( $have[ $m['id'] ] ) : ck_url_match( $m );
							?>
							<a class="ck-pk" href="<?php echo esc_url( $link ); ?>">
								<span class="ck-pk-lg"><?php echo ck_img( $m['league']['logo'], $m['league']['name'], 'ck-ll', 16, 'league' ) . esc_html( $m['league']['name'] ); ?><em><?php echo esc_html( $m['time'] . ' ' . ck_date_label( $m['date'] ) ); ?></em></span>
								<span class="ck-pk-t"><span><?php echo ck_img( $m['home']['logo'], $m['home']['name'], 'ck-tl', 30 ); ?><b><?php echo esc_html( $m['home']['name'] ); ?></b></span><em><?php echo esc_html( $p['score'] ); ?></em><span><?php echo ck_img( $m['away']['logo'], $m['away']['name'], 'ck-tl', 30 ); ?><b><?php echo esc_html( $m['away']['name'] ); ?></b></span></span>
								<span class="ck-pbar"><i class="ck-h" style="--w:<?php echo (int) $p['h']; ?>%"></i><i class="ck-d" style="--w:<?php echo (int) $p['d']; ?>%"></i><i class="ck-a" style="--w:<?php echo (int) $p['a']; ?>%"></i></span>
								<span class="ck-pk-n"><span><?php echo (int) $p['h']; ?>%</span><span><?php echo (int) $p['d']; ?>%</span><span><?php echo (int) $p['a']; ?>%</span></span>
								<span class="ck-pk-tips"><i><?php echo esc_html( $p['ah'] ); ?></i><i><?php echo esc_html( $p['ou_pick'] ); ?></i></span>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
			<?php
			if ( 1 === $paged ) {
				ck_term_content_block();
			}
			?>
		</div>
		<aside class="ck-layout-side">
			<?php get_template_part( 'parts/side-live' ); ?>
			<?php get_template_part( 'parts/side-standings', null, [ 'leagues' => array_filter( array_map( 'ck_league', [ 39, 140, 135, 78, 61 ] ) ) ] ); ?>
		</aside>
	</div>
</div>
<?php
get_footer();
