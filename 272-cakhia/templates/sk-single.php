<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$pid  = get_the_ID();
	$m    = ck_sk_match( $pid );
	$tips = ck_sk_tips( $pid );
	$p    = $m && ! empty( $m['id'] ) ? ck_predict( $m ) : null;
	$td   = $m ? ck_match_table_data( $m ) : null;
	$body = trim( get_the_content() );
	?>
	<div class="ck-wrap page">
		<?php
		$cat = get_the_category()[0] ?? null;
		$crumb = $cat && CK_SK_SLUG !== $cat->slug ? [ $cat->name, get_category_link( $cat ) ] : [ 'Soi kèo bóng đá', ck_sk_url() ];
		echo ck_breadcrumb( [ $crumb, [ get_the_title(), '' ] ] );
		?>
		<div class="ck-layout">
			<div class="ck-layout-main">
				<article class="ck-card ck-prose ck-article ck-sk-art">
					<h1><?php the_title(); ?></h1>
					<p class="ck-meta"><?php echo esc_html( get_the_date( 'd/m/Y H:i' ) ); ?> · <?php echo esc_html( get_the_author() ?: ck_brand() ); ?></p>

					<?php if ( $m ) : $sc = ck_has_score( $m ); ?>
						<a class="ck-skm ck-is-<?php echo esc_attr( ck_state( $m ) ); ?>" href="<?php echo esc_url( ck_url_match( $m ) ); ?>" data-mid="<?php echo (int) $m['id']; ?>">
							<span class="ck-skm-lg"><?php echo ck_img( $m['league']['logo'], $m['league']['name'], 'ck-ll', 18, 'league' ) . esc_html( $m['league']['name'] . ( $m['round'] ? ' · ' . ck_round_vi( $m['round'] ) : '' ) ); ?></span>
							<span class="ck-skm-t"><?php echo ck_img( $m['home']['logo'], $m['home']['name'], 'ck-tl', 56 ); ?><b><?php echo esc_html( $m['home']['name'] ); ?></b></span>
							<span class="ck-skm-c"><?php echo ck_status_badge( $m ); ?><strong><b data-sh><?php echo $sc ? esc_html( $m['gh'] ) : ''; ?></b><i><?php echo $sc ? ':' : 'VS'; ?></i><b data-sa><?php echo $sc ? esc_html( $m['ga'] ) : ''; ?></b></strong><small><?php echo esc_html( $m['time'] . ' · ' . wp_date( 'd/m/Y', $m['ts'] ) ); ?></small><em class="ck-btn-mini ck-live">Xem trực tiếp</em></span>
							<span class="ck-skm-t"><?php echo ck_img( $m['away']['logo'], $m['away']['name'], 'ck-tl', 56 ); ?><b><?php echo esc_html( $m['away']['name'] ); ?></b></span>
						</a>
					<?php endif; ?>

					<?php echo $m ? '' : ck_article_cover(); ?>

					<?php if ( $tips || $p ) : ?>
						<div class="ck-sktips">
							<?php foreach ( $tips as $t ) : ?><div><small><?php echo esc_html( $t['label'] ); ?></small><b><?php echo esc_html( $t['value'] ); ?></b></div><?php endforeach; ?>
							<?php if ( $p && ! isset( $tips['_ck_ah'] ) ) : ?><div><small>Kèo châu Á (mô hình)</small><b><?php echo esc_html( $p['ah'] ); ?></b></div><?php endif; ?>
							<?php if ( $p && ! isset( $tips['_ck_ou'] ) ) : ?><div><small>Tài xỉu (mô hình)</small><b><?php echo esc_html( $p['ou_pick'] ); ?></b></div><?php endif; ?>
							<?php if ( $p && ! isset( $tips['_ck_score'] ) ) : ?><div><small>Tỉ số (mô hình)</small><b><?php echo esc_html( $p['score'] ); ?></b></div><?php endif; ?>
						</div>
					<?php endif; ?>

					<?php
					$html = $body ? apply_filters( 'the_content', get_the_content() ) : ( $m ? ck_auto_preview( $m ) : '' );
					$secs = $m ? ck_sk_sections( $m, $p, $td ) : [];
					[ $html, $used ] = ck_sk_insert( $html, $secs );
					echo $html;

					$tail = [ 'du-doan' => 'Xác suất theo dữ liệu', 'bxh' => 'Vị trí trên bảng xếp hạng' ];
					foreach ( $tail as $key => $title ) {
						if ( isset( $secs[ $key ] ) && ! isset( $used[ $key ] ) ) {
							echo '<h2>' . esc_html( $title ) . '</h2>' . $secs[ $key ];
						}
					}
					?>

					<?php if ( $m ) : ?>
						<p class="ck-btns"><a class="ck-btn" href="<?php echo esc_url( ck_url_match( $m ) ); ?>">Xem trực tiếp <?php echo esc_html( $m['home']['name'] . ' vs ' . $m['away']['name'] ); ?></a></p>
					<?php endif; ?>
				</article>
				<?php comments_template(); ?>
				<?php
				$more = ck_sk_posts( [ 'per_page' => 6, 'exclude' => [ $pid ] ] );
				if ( $more->posts ) :
					?>
					<div class="ck-sec-in">
						<?php echo ck_section_head( 'Soi kèo khác', '', ck_sk_url(), 'Tất cả' ); ?>
						<div class="ck-skgrid"><?php foreach ( $more->posts as $x ) { echo ck_sk_card( $x ); } ?></div>
					</div>
				<?php endif; ?>
			</div>
			<aside class="ck-layout-side">
				<?php get_template_part( 'parts/side-live', null, [ 'exclude' => $m['id'] ?? 0 ] ); ?>
				<?php if ( $m && $td && $td['st'] ) { get_template_part( 'parts/side-standings', null, [ 'leagues' => [ ck_league( $m['league']['id'] ) ], 'highlight' => [ $m['home']['id'], $m['away']['id'] ], 'title' => 'BXH ' . $m['league']['name'] ] ); } ?>
			</aside>
		</div>
	</div>
	<?php
endwhile;
get_footer();
