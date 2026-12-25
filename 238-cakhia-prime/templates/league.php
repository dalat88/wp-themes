<?php
defined( 'ABSPATH' ) || exit;
$l = ckpr_ctx()['league'];
$list = ckpr_fx_league_matches( $l['id'], -7, 7 );
$live = array_values( array_filter( $list, 'ckpr_is_live' ) );
$next = array_values( array_filter( $list, function ( $m ) { return 'ns' === ckpr_state( $m ); } ) );
$done = array_values( array_filter( $list, 'ckpr_is_done' ) );
$st = ckpr_has_standings( $l ) ? ckpr_standings( $l['id'] ) : null;
$first = $live ? 'live' : ( $next ? 'next' : ( $st ? 'table' : 'done' ) );
get_header();
?>
<div class="ckpr-wrap page">
	<?php echo ckpr_breadcrumb( [ [ 'Giải đấu', home_url( 'giai-dau/' ) ], [ $l['name'], '' ] ] ); ?>
	<div class="ckpr-lhero">
		<?php echo ckpr_img( $l['logo'], $l['name'], 'ckpr-lhero-logo', 88, 'league' ); ?>
		<div>
			<span class="ckpr-eyebrow"><?php if ( $l['flag'] ) : ?><img src="<?php echo esc_url( $l['flag'] ); ?>" alt="<?php echo esc_attr( 'Cờ ' . ( $l['country'] ?? '' ) ); ?>" width="18" height="12"><?php endif; ?><?php echo esc_html( $l['country'] ); ?></span>
			<h1><?php echo esc_html( $l['name'] ); ?></h1>
			<p><?php echo esc_html( $l['name_en'] ); ?><?php echo ! empty( $l['season'] ) ? ' · Mùa ' . esc_html( CKPR_API::season( (int) $l['id'], (int) $l['season'] ) ) : ''; ?></p>
		</div>
		<div class="ckpr-stats">
			<div class="ckpr-stat ckpr-live"><b><?php echo count( $live ); ?></b><span>Đang live</span></div>
			<div class="ckpr-stat"><b><?php echo count( $next ); ?></b><span>Sắp đá</span></div>
			<div class="ckpr-stat"><b><?php echo count( $done ); ?></b><span>Đã xong</span></div>
		</div>
	</div>
	<div class="ckpr-layout">
		<div class="ckpr-layout-main">
			<div class="ckpr-card" data-tabs>
				<div class="ckpr-tabs ckpr-line" role="tablist">
					<?php if ( $live ) : ?><button type="button" data-tab="live" class="<?php echo 'live' === $first ? 'ckpr-on' : ''; ?>"><i class="ckpr-dot"></i>Trực tiếp <span><?php echo count( $live ); ?></span></button><?php endif; ?>
					<button type="button" data-tab="next" class="<?php echo 'next' === $first ? 'ckpr-on' : ''; ?>">Lịch thi đấu <span><?php echo count( $next ); ?></span></button>
					<button type="button" data-tab="done" class="<?php echo 'done' === $first ? 'ckpr-on' : ''; ?>">Kết quả <span><?php echo count( $done ); ?></span></button>
					<?php if ( $st ) : ?><button type="button" data-tab="table" class="<?php echo 'table' === $first ? 'ckpr-on' : ''; ?>">Bảng xếp hạng</button><?php endif; ?>
				</div>
				<?php if ( $live ) : ?><div data-pane="live" <?php echo 'live' === $first ? '' : 'hidden'; ?>><div class="ckpr-tiles"><?php
				foreach ( $live as $m ) {
					echo ckpr_live_tile( $m );
				}
				?></div></div><?php endif; ?>
				<div data-pane="next" <?php echo 'next' === $first ? '' : 'hidden'; ?>>
					<?php
					$by = [];
					foreach ( $next as $m ) {
						$by[ $m['date'] ][] = $m;
					}
					if ( ! $by ) {
						echo ckpr_groups_html( [], 'Chưa có lịch thi đấu sắp tới.' );
					}
					foreach ( $by as $d => $ms ) {
						echo '<h3 class="ckpr-dhead">' . esc_html( ckpr_date_label( $d, true ) )
							. '</h3><div class="ckpr-lgroup-b">';
						foreach ( $ms as $m ) {
							echo ckpr_match_row( $m );
						}
						echo '</div>';
					}
					?>
				</div>
				<div data-pane="done" <?php echo 'done' === $first ? '' : 'hidden'; ?>><?php
				if ( ! $done ) {
					echo ckpr_groups_html( [], 'Chưa có kết quả gần đây.' );
				} else {
					echo '<div class="ckpr-lgroup-b">';
					foreach ( array_reverse( $done ) as $m ) {
						echo ckpr_match_row( $m );
					}
					echo '</div>';
				}
				?></div>
				<?php if ( $st ) : ?><div data-pane="table" <?php echo 'table' === $first ? '' : 'hidden'; ?>><?php echo ckpr_standings_table( $st ); ?></div><?php endif; ?>
			</div>
		</div>
		<aside class="ckpr-layout-side">
			<?php get_template_part( 'parts/side-live' ); ?>
			<?php get_template_part( 'parts/side-leagues' ); ?>
		</aside>
	</div>
</div>
<?php
get_footer();
