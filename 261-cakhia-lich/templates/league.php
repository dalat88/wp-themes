<?php
defined( 'ABSPATH' ) || exit;
$l = ckli_ctx()['league'];
$list = ckli_fx_league_matches( $l['id'], -7, 7 );
$live = array_values( array_filter( $list, 'ckli_is_live' ) );
$next = array_values( array_filter( $list, function ( $m ) { return 'ns' === ckli_state( $m ); } ) );
$done = array_values( array_filter( $list, 'ckli_is_done' ) );
$st = ckli_has_standings( $l ) ? ckli_standings( $l['id'] ) : null;
$first = $live ? 'live' : ( $next ? 'next' : ( $st ? 'table' : 'done' ) );
get_header();
?>
<div class="ckli-wrap page">
	<?php echo ckli_breadcrumb( [ [ 'Giải đấu', home_url( 'giai-dau/' ) ], [ $l['name'], '' ] ] ); ?>
	<div class="ckli-lhero">
		<?php echo ckli_img( $l['logo'], $l['name'], 'ckli-lhero-logo', 88, 'league' ); ?>
		<div>
			<span class="ckli-eyebrow"><?php if ( $l['flag'] ) : ?><img src="<?php echo esc_url( $l['flag'] ); ?>" alt="<?php echo esc_attr( 'Cờ ' . ( $l['country'] ?? '' ) ); ?>" width="18" height="12"><?php endif; ?><?php echo esc_html( $l['country'] ); ?></span>
			<h1><?php echo esc_html( $l['name'] ); ?></h1>
			<p><?php echo esc_html( $l['name_en'] ); ?><?php echo ! empty( $l['season'] ) ? ' · Mùa ' . esc_html( CKLI_API::season( (int) $l['id'], (int) $l['season'] ) ) : ''; ?></p>
		</div>
		<div class="ckli-stats">
			<div class="ckli-stat ckli-live"><b><?php echo count( $live ); ?></b><span>Đang live</span></div>
			<div class="ckli-stat"><b><?php echo count( $next ); ?></b><span>Sắp đá</span></div>
			<div class="ckli-stat"><b><?php echo count( $done ); ?></b><span>Đã xong</span></div>
		</div>
	</div>
	<div class="ckli-layout">
		<div class="ckli-layout-main">
			<div class="ckli-card" data-tabs>
				<div class="ckli-tabs ckli-line" role="tablist">
					<?php if ( $live ) : ?><button type="button" data-tab="live" class="<?php echo 'live' === $first ? 'ckli-on' : ''; ?>"><i class="ckli-dot"></i>Trực tiếp <span><?php echo count( $live ); ?></span></button><?php endif; ?>
					<button type="button" data-tab="next" class="<?php echo 'next' === $first ? 'ckli-on' : ''; ?>">Lịch thi đấu <span><?php echo count( $next ); ?></span></button>
					<button type="button" data-tab="done" class="<?php echo 'done' === $first ? 'ckli-on' : ''; ?>">Kết quả <span><?php echo count( $done ); ?></span></button>
					<?php if ( $st ) : ?><button type="button" data-tab="table" class="<?php echo 'table' === $first ? 'ckli-on' : ''; ?>">Bảng xếp hạng</button><?php endif; ?>
				</div>
				<?php if ( $live ) : ?><div data-pane="live" <?php echo 'live' === $first ? '' : 'hidden'; ?>><div class="ckli-tiles"><?php
				foreach ( $live as $m ) {
					echo ckli_live_tile( $m );
				}
				?></div></div><?php endif; ?>
				<div data-pane="next" <?php echo 'next' === $first ? '' : 'hidden'; ?>>
					<?php
					$by = [];
					foreach ( $next as $m ) {
						$by[ $m['date'] ][] = $m;
					}
					if ( ! $by ) {
						echo ckli_groups_html( [], 'Chưa có lịch thi đấu sắp tới.' );
					}
					foreach ( $by as $d => $ms ) {
						echo '<h3 class="ckli-dhead">' . esc_html( ckli_date_label( $d, true ) )
							. '</h3><div class="ckli-lgroup-b">';
						foreach ( $ms as $m ) {
							echo ckli_match_row( $m );
						}
						echo '</div>';
					}
					?>
				</div>
				<div data-pane="done" <?php echo 'done' === $first ? '' : 'hidden'; ?>><?php
				if ( ! $done ) {
					echo ckli_groups_html( [], 'Chưa có kết quả gần đây.' );
				} else {
					echo '<div class="ckli-lgroup-b">';
					foreach ( array_reverse( $done ) as $m ) {
						echo ckli_match_row( $m );
					}
					echo '</div>';
				}
				?></div>
				<?php if ( $st ) : ?><div data-pane="table" <?php echo 'table' === $first ? '' : 'hidden'; ?>><?php echo ckli_standings_table( $st ); ?></div><?php endif; ?>
			</div>
		</div>
		<aside class="ckli-layout-side">
			<?php get_template_part( 'parts/side-live' ); ?>
			<?php get_template_part( 'parts/side-leagues' ); ?>
		</aside>
	</div>
</div>
<?php
get_footer();
