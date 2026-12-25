<?php
defined( 'ABSPATH' ) || exit;
$l = ckkq_ctx()['league'];
$list = ckkq_fx_league_matches( $l['id'], -7, 7 );
$live = array_values( array_filter( $list, 'ckkq_is_live' ) );
$next = array_values( array_filter( $list, function ( $m ) { return 'ns' === ckkq_state( $m ); } ) );
$done = array_values( array_filter( $list, 'ckkq_is_done' ) );
$st = ckkq_has_standings( $l ) ? ckkq_standings( $l['id'] ) : null;
$first = $live ? 'live' : ( $next ? 'next' : ( $st ? 'table' : 'done' ) );
get_header();
?>
<div class="ckkq-wrap page">
	<?php echo ckkq_breadcrumb( [ [ 'Giải đấu', home_url( 'giai-dau/' ) ], [ $l['name'], '' ] ] ); ?>
	<div class="ckkq-lhero">
		<?php echo ckkq_img( $l['logo'], $l['name'], 'ckkq-lhero-logo', 88, 'league' ); ?>
		<div>
			<span class="ckkq-eyebrow"><?php if ( $l['flag'] ) : ?><img src="<?php echo esc_url( $l['flag'] ); ?>" alt="<?php echo esc_attr( 'Cờ ' . ( $l['country'] ?? '' ) ); ?>" width="18" height="12"><?php endif; ?><?php echo esc_html( $l['country'] ); ?></span>
			<h1><?php echo esc_html( $l['name'] ); ?></h1>
			<p><?php echo esc_html( $l['name_en'] ); ?><?php echo ! empty( $l['season'] ) ? ' · Mùa ' . esc_html( CKKQ_API::season( (int) $l['id'], (int) $l['season'] ) ) : ''; ?></p>
		</div>
		<div class="ckkq-stats">
			<div class="ckkq-stat ckkq-live"><b><?php echo count( $live ); ?></b><span>Đang live</span></div>
			<div class="ckkq-stat"><b><?php echo count( $next ); ?></b><span>Sắp đá</span></div>
			<div class="ckkq-stat"><b><?php echo count( $done ); ?></b><span>Đã xong</span></div>
		</div>
	</div>
	<div class="ckkq-layout">
		<div class="ckkq-layout-main">
			<div class="ckkq-card" data-tabs>
				<div class="ckkq-tabs ckkq-line" role="tablist">
					<?php if ( $live ) : ?><button type="button" data-tab="live" class="<?php echo 'live' === $first ? 'ckkq-on' : ''; ?>"><i class="ckkq-dot"></i>Trực tiếp <span><?php echo count( $live ); ?></span></button><?php endif; ?>
					<button type="button" data-tab="next" class="<?php echo 'next' === $first ? 'ckkq-on' : ''; ?>">Lịch thi đấu <span><?php echo count( $next ); ?></span></button>
					<button type="button" data-tab="done" class="<?php echo 'done' === $first ? 'ckkq-on' : ''; ?>">Kết quả <span><?php echo count( $done ); ?></span></button>
					<?php if ( $st ) : ?><button type="button" data-tab="table" class="<?php echo 'table' === $first ? 'ckkq-on' : ''; ?>">Bảng xếp hạng</button><?php endif; ?>
				</div>
				<?php if ( $live ) : ?><div data-pane="live" <?php echo 'live' === $first ? '' : 'hidden'; ?>><div class="ckkq-tiles"><?php
				foreach ( $live as $m ) {
					echo ckkq_live_tile( $m );
				}
				?></div></div><?php endif; ?>
				<div data-pane="next" <?php echo 'next' === $first ? '' : 'hidden'; ?>>
					<?php
					$by = [];
					foreach ( $next as $m ) {
						$by[ $m['date'] ][] = $m;
					}
					if ( ! $by ) {
						echo ckkq_groups_html( [], 'Chưa có lịch thi đấu sắp tới.' );
					}
					foreach ( $by as $d => $ms ) {
						echo '<h3 class="ckkq-dhead">' . esc_html( ckkq_date_label( $d, true ) )
							. '</h3><div class="ckkq-lgroup-b">';
						foreach ( $ms as $m ) {
							echo ckkq_match_row( $m );
						}
						echo '</div>';
					}
					?>
				</div>
				<div data-pane="done" <?php echo 'done' === $first ? '' : 'hidden'; ?>><?php
				if ( ! $done ) {
					echo ckkq_groups_html( [], 'Chưa có kết quả gần đây.' );
				} else {
					echo '<div class="ckkq-lgroup-b">';
					foreach ( array_reverse( $done ) as $m ) {
						echo ckkq_match_row( $m );
					}
					echo '</div>';
				}
				?></div>
				<?php if ( $st ) : ?><div data-pane="table" <?php echo 'table' === $first ? '' : 'hidden'; ?>><?php echo ckkq_standings_table( $st ); ?></div><?php endif; ?>
			</div>
		</div>
		<aside class="ckkq-layout-side">
			<?php get_template_part( 'parts/side-live' ); ?>
			<?php get_template_part( 'parts/side-leagues' ); ?>
		</aside>
	</div>
</div>
<?php
get_footer();
