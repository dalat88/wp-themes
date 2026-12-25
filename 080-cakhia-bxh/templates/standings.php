<?php
defined( 'ABSPATH' ) || exit;
$ctx = ckbx_ctx();
$map = ckbx_standings_map();
$tops = array_values( array_filter(
	array_map( function ( $id ) use ( $map ) { return $map[ $id ] ?? null; }, ckbx_top_league_ids() )
) );
$cur = $ctx['league'] ?? ( $tops[0] ?? null );
$lmap = $cur ? ( $map[ $cur['id'] ] ?? null ) : null;
$want = isset( $_GET['mua'] ) ? (int) $_GET['mua'] : null;
$st = $cur ? ckbx_standings( $cur['id'], $want ) : null;
$raw = $cur ? ckbx_standings_raw( $cur['id'] ) : null;
$sname = function ( $y ) use ( $st ) { return $y; };

$main = [];
if ( $st ) {
	$most = -1;
	foreach ( $st['groups'] as $g => $rows ) {
		$pl = array_sum( array_column( $rows, 'pl' ) );
		if ( count( $rows ) >= count( $main ) && $pl > $most ) {
			$main = $rows;
			$most = $pl;
		}
	}
}
$leaders = [];
if ( $main ) {
	$pick = function ( $key, $dir = 1, $per = false ) use ( $main ) {
		$rows = $main;
		usort( $rows, function ( $a, $b ) use ( $key, $dir, $per ) {
			$va = $per ? $a[ $key ] / max( 1, $a['pl'] ) : $a[ $key ];
			$vb = $per ? $b[ $key ] / max( 1, $b['pl'] ) : $b[ $key ];
			return $dir * ( $vb <=> $va );
		} );
		return $rows[0];
	};
	$leaders = [
		[ 'Hàng công mạnh nhất', $pick( 'gf' ), 'gf', 'bàn thắng' ],
		[ 'Hàng thủ tốt nhất', $pick( 'ga', -1 ), 'ga', 'bàn thua' ],
		[ 'Thắng nhiều nhất', $pick( 'w' ), 'w', 'trận thắng' ],
		[ 'Hòa nhiều nhất', $pick( 'd' ), 'd', 'trận hòa' ],
		[ 'Thua nhiều nhất', $pick( 'l' ), 'l', 'trận thua' ],
		[ 'Hiệu số tốt nhất', $pick( 'gd' ), 'gd', 'hiệu số' ],
	];
	$tot_g = array_sum( array_column( $main, 'gf' ) );
	$tot_pl = array_sum( array_column( $main, 'pl' ) ) / 2;
}
$champs = [];
if ( $raw ) {
	foreach ( $raw['seasons'] as $y => $groups ) {
		$best = null;
		foreach ( $groups as $g => $rows ) {
			foreach ( $rows as $r ) {
				if ( 1 === (int) $r['rk'] && ( ! $best || (int) $r['pl'] > (int) $best['pl'] ) ) {
					$best = $r + [ 'group' => trim( $g ) ];
				}
			}
		}
		if ( $best ) {
			$champs[ $y ] = $best;
		}
	}
}
$by = [];
foreach ( $map as $l ) {
	$by[ $l['country'] ?: 'Quốc tế' ][] = $l;
}
uksort( $by, function ( $a, $b ) { return [ 'Quốc tế' !== $a, $a ] <=> [ 'Quốc tế' !== $b, $b ]; } );
get_header();
?>
<div class="ckbx-wrap page">
	<?php echo ckbx_breadcrumb( $ctx['id'] && $cur ? [ [ 'Bảng xếp hạng', home_url( 'bang-xep-hang/' ) ], [ $cur['name'], '' ] ] : [ [ 'Bảng xếp hạng', '' ] ] ); ?>
	<div class="ckbx-phead">
		<div class="ckbx-phead-lg">
			<?php
			if ( $cur ) {
				echo ckbx_img( $cur['logo'], $cur['name'], 'ckbx-phead-logo', 64, 'league' );
			}
			?>
			<div>
				<span class="ckbx-eyebrow"><?php if ( ! empty( $cur['flag'] ) ) : ?><img src="<?php echo esc_url( $cur['flag'] ); ?>" alt="<?php echo esc_attr( 'Cờ ' . ( $cur['country'] ?? '' ) ); ?>" width="18" height="12"> <?php endif; ?><?php echo esc_html( ( $cur['country'] ?? '' ) . ( $st ? ' · Mùa ' . CKBX_API::season( (int) $cur['id'], (int) $st['season'] ) : '' ) ); ?></span>
				<h1>Bảng xếp hạng <span class="ckbx-grad"><?php echo esc_html( $cur['name'] ?? 'bóng đá' ); ?></span><?php echo $st && $want && $st['season'] !== $st['seasons'][0] ? ' ' . esc_html( CKBX_API::season( (int) $cur['id'], (int) $st['season'] ) ) : ''; ?></h1>
				<?php if ( $cur && ! empty( $st['meta']['updated_at'] ) ) : ?><p>Cập nhật: <?php echo esc_html( ckbx_updated( $st['meta']['updated_at'] ) ); ?> · <?php echo count( $st['seasons'] ); ?> mùa giải có dữ liệu</p><?php endif; ?>
			</div>
		</div>
		<?php if ( $st && count( $st['seasons'] ) > 1 ) : ?>
			<label class="ckbx-selw ckbx-big"><span>Mùa giải</span><select data-goto>
				<?php foreach ( $st['seasons'] as $y ) : ?><option value="<?php echo esc_url( $y === $st['seasons'][0] ? ckbx_url_standings( $cur ) : add_query_arg( 'mua', $y, ckbx_url_standings( $cur ) ) ); ?>" <?php selected( $y, $st['season'] ); ?>><?php echo esc_html( CKBX_API::season( (int) $cur['id'], (int) $y, (int) max( $st['seasons'] ) ) ); ?></option><?php endforeach; ?>
			</select></label>
		<?php endif; ?>
	</div>
	<div class="ckbx-lchips">
		<?php foreach ( $tops as $l ) : ?>
			<a class="ckbx-lchip <?php echo $cur && $cur['id'] === $l['id'] ? 'ckbx-on' : ''; ?>" href="<?php echo esc_url( ckbx_url_standings( $l ) ); ?>"><?php echo ckbx_img( $l['logo'], $l['name'], 'ckbx-ll', 22, 'league' ); ?><span><?php echo esc_html( $l['name'] ); ?></span></a>
		<?php endforeach; ?>
		<button type="button" class="ckbx-lchip ckbx-all" data-open-lpick><svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg><span>Tất cả <?php echo count( $map ); ?> giải</span></button>
	</div>
	<div class="ckbx-lpick ckbx-card" data-lpick hidden>
		<label class="ckbx-filter ckbx-wide"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg><input type="search" placeholder="Tìm trong <?php echo count( $map ); ?> giải có bảng xếp hạng (tên giải, quốc gia)…" data-lpick-q></label>
		<div class="ckbx-lpick-b">
			<?php foreach ( $by as $c => $ls ) : ?>
				<div class="ckbx-lpick-c" data-lpick-c>
					<h4><?php if ( ! empty( $ls[0]['flag'] ) ) : ?><img src="<?php echo esc_url( $ls[0]['flag'] ); ?>" alt="<?php echo esc_attr( 'Cờ ' . ( $ls[0]['country'] ?? '' ) ); ?>" width="16" height="11" loading="lazy"> <?php endif; ?><?php echo esc_html( $c ); ?> <small><?php echo count( $ls ); ?></small></h4>
					<?php foreach ( $ls as $l ) : ?>
						<a href="<?php echo esc_url( ckbx_url_standings( $l ) ); ?>" data-s="<?php echo esc_attr( strtolower( remove_accents( $l['name'] . ' ' . $l['name_en'] . ' ' . $c . ' ' . $l['country_en'] ) ) ); ?>" class="<?php echo $cur && $cur['id'] === $l['id'] ? 'ckbx-on' : ''; ?>"><?php echo esc_html( $l['name'] ); ?><em><?php echo esc_html( count( $l['years'] ) . ' mùa' ); ?></em></a>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<div class="ckbx-layout">
		<div class="ckbx-layout-main">
			<div class="ckbx-card" data-tabs>
				<div class="ckbx-tabs ckbx-line" role="tablist">
					<button type="button" class="ckbx-on" data-tab="tb">Bảng xếp hạng</button>
					<?php if ( $leaders ) : ?><button type="button" data-tab="ss">Thống kê mùa</button><?php endif; ?>
					<?php if ( $champs ) : ?><button type="button" data-tab="ch">Lịch sử ngôi đầu <span><?php echo count( $champs ); ?></span></button><?php endif; ?>
					<?php if ( $lmap ) : ?><button type="button" data-tab="if">Thông tin giải</button><?php endif; ?>
				</div>
				<div data-pane="tb"><?php echo ckbx_standings_table( $st ); ?></div>
				<?php if ( $leaders ) : ?>
				<div data-pane="ss" hidden>
					<div class="ckbx-statg">
						<div class="ckbx-statc"><small>Tổng số bàn</small><b><?php echo (int) $tot_g; ?></b><span><?php echo esc_html( number_format( $tot_pl ? $tot_g / $tot_pl : 0, 2, ',', '' ) ); ?> bàn/trận</span></div>
						<div class="ckbx-statc"><small>Số trận đã đá</small><b><?php echo (int) $tot_pl; ?></b><span><?php echo count( $main ); ?> đội</span></div>
						<?php foreach ( $leaders as $x ) : ?>
							<div class="ckbx-statc"><small><?php echo esc_html( $x[0] ); ?></small><b><?php echo ckbx_img( $x[1]['team']['logo'], $x[1]['team']['name'], 'ckbx-tl', 22 ) . esc_html( $x[1]['team']['name'] ); ?></b><span><?php echo esc_html( ( 'gd' === $x[2] && $x[1]['gd'] > 0 ? '+' : '' ) . $x[1][ $x[2] ] . ' ' . $x[3] ); ?></span></div>
						<?php endforeach; ?>
					</div>
					<h3 class="ckbx-ph3">Bảng tổng hợp</h3>
					<div class="ckbx-tscroll"><table class="ckbx-xtable">
						<thead><tr><th>#</th><th class="ckbx-l">Đội</th><th>Tr</th><th>%T</th><th>%H</th><th>%B</th><th>BT/tr</th><th>BB/tr</th><th>Đ/tr</th></tr></thead>
						<tbody>
						<?php
						foreach ( $main as $r ) :
							$pl = max( 1, (int) $r['pl'] );
							?>
							<tr><td><?php echo (int) $r['rk']; ?></td><td class="ckbx-l"><?php echo ckbx_img( $r['team']['logo'], $r['team']['name'], 'ckbx-tl', 18 ) . esc_html( $r['team']['name'] ); ?></td><td><?php echo (int) $r['pl']; ?></td><td><?php echo round( 100 * $r['w'] / $pl ); ?>%</td><td><?php echo round( 100 * $r['d'] / $pl ); ?>%</td><td><?php echo round( 100 * $r['l'] / $pl ); ?>%</td><td><?php echo esc_html( number_format( $r['gf'] / $pl, 2, ',', '' ) ); ?></td><td><?php echo esc_html( number_format( $r['ga'] / $pl, 2, ',', '' ) ); ?></td><td><b><?php echo esc_html( number_format( $r['pts'] / $pl, 2, ',', '' ) ); ?></b></td></tr>
						<?php endforeach; ?>
						</tbody>
					</table></div>
				</div>
				<?php endif; ?>
				<?php if ( $champs ) : ?>
				<div data-pane="ch" hidden>
					<div class="ckbx-tscroll"><table class="ckbx-xtable">
						<thead><tr><th>Mùa</th><th class="ckbx-l">Đội đứng đầu</th><th class="ckbx-l">Giai đoạn</th><th>Tr</th><th>T-H-B</th><th>BT</th><th>Đ</th></tr></thead>
						<tbody>
						<?php foreach ( $champs as $y => $r ) : ?>
							<tr class="<?php echo $st && $y === $st['season'] ? 'ckbx-hl' : ''; ?>"><td><a href="<?php echo esc_url( add_query_arg( 'mua', $y, ckbx_url_standings( $cur ) ) ); ?>"><?php echo esc_html( CKBX_API::season( (int) $cur['id'], (int) $y, (int) max( $st['seasons'] ) ) ); ?></a></td><td class="ckbx-l"><?php echo ckbx_img( $r['team']['logo'], $r['team']['name'], 'ckbx-tl', 20 ) . '<b>' . esc_html( $r['team']['name'] ) . '</b>'; ?></td><td class="ckbx-l"><small><?php echo esc_html( $r['group'] ); ?></small></td><td><?php echo (int) $r['pl']; ?></td><td><?php echo (int) $r['w'] . '-' . (int) $r['d'] . '-' . (int) $r['l']; ?></td><td><?php echo (int) $r['gf'] . ':' . (int) $r['ga']; ?></td><td><b><?php echo (int) $r['pts']; ?></b></td></tr>
						<?php endforeach; ?>
						</tbody>
					</table></div>
					<p class="ckbx-note">Mùa đang diễn ra hiển thị đội đang dẫn đầu tại thời điểm cập nhật.</p>
				</div>
				<?php endif; ?>
				<?php if ( $lmap ) : ?>
				<div data-pane="if" hidden>
					<table class="ckbx-dtable"><tbody>
						<tr><th>Tên giải</th><td><?php echo esc_html( $lmap['name'] ); ?></td></tr>
						<tr><th>Tên gốc</th><td><?php echo esc_html( $lmap['name_en'] ); ?></td></tr>
						<tr><th>Quốc gia</th><td><?php echo esc_html( $lmap['country'] . ' (' . $lmap['country_en'] . ')' ); ?></td></tr>
						<tr><th>Mã giải</th><td>#<?php echo (int) $lmap['id']; ?></td></tr>
						<tr><th>Các mùa có BXH</th><td class="ckbx-yrs"><?php
						foreach ( $lmap['years'] as $y ) {
							echo '<a class="' . ( $st && $y === $st['season'] ? 'ckbx-on' : '' ) . '" href="'
								. esc_url( add_query_arg( 'mua', $y, ckbx_url_standings( $cur ) ) ) . '">' . esc_html( CKBX_API::season( (int) $cur['id'], (int) $y, (int) max( $st['seasons'] ) ) )
								. '</a>';
						}
						?></td></tr>
						<?php if ( $raw ) : ?><tr><th>Số đội từng tham dự</th><td><?php echo count( $raw['teams'] ); ?></td></tr><?php endif; ?>
						<?php if ( ! empty( $raw['meta']['total_rows'] ) ) : ?><tr><th>Tổng số dòng BXH</th><td><?php echo (int) $raw['meta']['total_rows']; ?></td></tr><?php endif; ?>
					</tbody></table>
					<p class="ckbx-btns"><a class="ckbx-btn" href="<?php echo esc_url( ckbx_url_league( $cur ) ); ?>">Lịch thi đấu &amp; kết quả <?php echo esc_html( $cur['name'] ); ?></a></p>
				</div>
				<?php endif; ?>
			</div>
		</div>
		<aside class="ckbx-layout-side">
			<?php get_template_part( 'parts/side-live' ); ?>
			<?php get_template_part( 'parts/side-leagues' ); ?>
		</aside>
	</div>
</div>
<?php
get_footer();
