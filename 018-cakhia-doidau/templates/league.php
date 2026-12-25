<?php
defined( 'ABSPATH' ) || exit;
$l = ckdd_ctx()['league'];
$list = ckdd_fx_league_matches( $l['id'], -7, 7 );
$live = array_values( array_filter( $list, 'ckdd_is_live' ) );
$next = array_values( array_filter( $list, function ( $m ) { return 'ns' === ckdd_state( $m ); } ) );
$done = array_values( array_filter( $list, 'ckdd_is_done' ) );
$st = ckdd_has_standings( $l ) ? ckdd_standings( $l['id'] ) : null;
$first = $live ? 'live' : ( $next ? 'next' : ( $st ? 'table' : 'done' ) );
get_header();
?>
<div class="ckdd-wrap page">
	<?php echo ckdd_breadcrumb( [ [ 'Giải đấu', home_url( 'giai-dau/' ) ], [ $l['name'], '' ] ] ); ?>
	<div class="ckdd-lhero">
		<?php echo ckdd_img( $l['logo'], $l['name'], 'ckdd-lhero-logo', 88, 'league' ); ?>
		<div>
			<span class="ckdd-eyebrow"><?php if ( $l['flag'] ) : ?><img src="<?php echo esc_url( $l['flag'] ); ?>" alt="<?php echo esc_attr( 'Cờ ' . ( $l['country'] ?? '' ) ); ?>" width="18" height="12"><?php endif; ?><?php echo esc_html( $l['country'] ); ?></span>
			<h1><?php echo esc_html( $l['name'] ); ?></h1>
			<p><?php echo esc_html( $l['name_en'] ); ?><?php echo ! empty( $l['season'] ) ? ' · Mùa ' . esc_html( CKDD_API::season( (int) $l['id'], (int) $l['season'] ) ) : ''; ?></p>
		</div>
		<div class="ckdd-stats">
			<div class="ckdd-stat ckdd-live"><b><?php echo count( $live ); ?></b><span>Đang live</span></div>
			<div class="ckdd-stat"><b><?php echo count( $next ); ?></b><span>Sắp đá</span></div>
			<div class="ckdd-stat"><b><?php echo count( $done ); ?></b><span>Đã xong</span></div>
		</div>
	</div>
	<div class="ckdd-layout">
		<div class="ckdd-layout-main">
			<div class="ckdd-card" data-tabs>
				<div class="ckdd-tabs ckdd-line" role="tablist">
					<?php if ( $live ) : ?><button type="button" data-tab="live" class="<?php echo 'live' === $first ? 'ckdd-on' : ''; ?>"><i class="ckdd-dot"></i>Trực tiếp <span><?php echo count( $live ); ?></span></button><?php endif; ?>
					<button type="button" data-tab="next" class="<?php echo 'next' === $first ? 'ckdd-on' : ''; ?>">Lịch thi đấu <span><?php echo count( $next ); ?></span></button>
					<button type="button" data-tab="done" class="<?php echo 'done' === $first ? 'ckdd-on' : ''; ?>">Kết quả <span><?php echo count( $done ); ?></span></button>
					<?php if ( $st ) : ?><button type="button" data-tab="table" class="<?php echo 'table' === $first ? 'ckdd-on' : ''; ?>">Bảng xếp hạng</button><?php endif; ?>
				</div>
				<?php if ( $live ) : ?><div data-pane="live" <?php echo 'live' === $first ? '' : 'hidden'; ?>><div class="ckdd-tiles"><?php
				foreach ( $live as $m ) {
					echo ckdd_live_tile( $m );
				}
				?></div></div><?php endif; ?>
				<div data-pane="next" <?php echo 'next' === $first ? '' : 'hidden'; ?>>
					<?php
					$by = [];
					foreach ( $next as $m ) {
						$by[ $m['date'] ][] = $m;
					}
					if ( ! $by ) {
						echo ckdd_groups_html( [], 'Chưa có lịch thi đấu sắp tới.' );
					}
					foreach ( $by as $d => $ms ) {
						echo '<h3 class="ckdd-dhead">' . esc_html( ckdd_date_label( $d, true ) )
							. '</h3><div class="ckdd-lgroup-b">';
						foreach ( $ms as $m ) {
							echo ckdd_match_row( $m );
						}
						echo '</div>';
					}
					?>
				</div>
				<div data-pane="done" <?php echo 'done' === $first ? '' : 'hidden'; ?>><?php
				if ( ! $done ) {
					echo ckdd_groups_html( [], 'Chưa có kết quả gần đây.' );
				} else {
					echo '<div class="ckdd-lgroup-b">';
					foreach ( array_reverse( $done ) as $m ) {
						echo ckdd_match_row( $m );
					}
					echo '</div>';
				}
				?></div>
				<?php if ( $st ) : ?><div data-pane="table" <?php echo 'table' === $first ? '' : 'hidden'; ?>><?php echo ckdd_standings_table( $st ); ?></div><?php endif; ?>
			</div>
		</div>
		<aside class="ckdd-layout-side">
			<?php get_template_part( 'parts/side-live' ); ?>
			<?php get_template_part( 'parts/side-leagues' ); ?>
		</aside>
	</div>
</div>
<?php
get_footer();
