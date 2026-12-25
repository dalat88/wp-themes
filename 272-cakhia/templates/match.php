<?php
defined( 'ABSPATH' ) || exit;
$m = ck_ctx()['match'];
$l = $m['league'];
$lid = (int) $l['id'];
$lfull = $lid ? ck_league( $lid ) : null;
$lmap = $lid ? ( ck_standings_map()[ $lid ] ?? null ) : null;
$is_fx = ! empty( $m['id'] );
$lurl = $lid ? ck_url_league( $l ) : '';
$td = $is_fx
	? ck_match_table_data( $m )
	: [ 'st' => null, 'h' => null, 'a' => null, 'hrows' => [], 'arows' => [], 'hhist' => [], 'ahist' => [] ];
$st = $td['st'];
$hs = ck_row_stats( $td['h'] );
$as = ck_row_stats( $td['a'] );
$pred = $is_fx ? ck_predict( $m ) : null;
$arts = $is_fx ? ck_sk_posts( [ 'fixture' => $m['id'], 'per_page' => 6 ] )->posts : [];
$same = $lid
	? array_values( array_filter(
		ck_fx_league_matches( $lid, -3, 7 ),
		function ( $x ) use ( $m ) { return $x['id'] !== $m['id']; }
	) )
	: [];
$both = $is_fx ? ck_fx_team_matches( [ $m['home']['id'], $m['away']['id'] ] ) : [];
unset( $both[ $m['id'] ] );
$has = function ( $x, $tid ) { return $x['home']['id'] === $tid || $x['away']['id'] === $tid; };
$hm = array_values( array_filter( $both, function ( $x ) use ( $has, $m ) { return $has( $x, $m['home']['id'] ); } ) );
$am = array_values( array_filter( $both, function ( $x ) use ( $has, $m ) { return $has( $x, $m['away']['id'] ); } ) );
$h2h = array_values( array_filter(
	$both,
	function ( $x ) use ( $has, $m ) { return $has( $x, $m['home']['id'] ) && $has( $x, $m['away']['id'] ); }
) );
$sc = ck_has_score( $m );
$hn = $m['home']['name'];
$an = $m['away']['name'];
$vs = $hn . ' vs ' . $an;
$dlabel = wp_date( 'd/m/Y', $m['ts'] );
$brand = ck_brand();
$state = ck_state( $m );
$blvs = array_values( array_unique(
	array_map( function ( $s ) { return preg_replace( '/ · (HD|SD)$/', '', $s['label'] ); }, $m['streams'] ?? [] )
) );
$tags = array_filter( explode( ',', (string) ( $m['tags'] ?? '' ) ) );
$tag_vi = [
	'league' => 'Giải lớn',
	'round' => 'Vòng quan trọng',
	'goals' => 'Mưa bàn thắng',
	'live' => 'Đang diễn ra',
	'recent' => 'Mới cập nhật',
	'soon' => 'Sắp diễn ra',
	'hot' => 'Tâm điểm'
];
$val = function ( $v ) { return ( '' === $v || null === $v ) ? '—' : $v; };
$pair = function ( $h, $a ) { return ( '' === $h || null === $h ) ? '—' : $h . ' - ' . $a; };
$ft_h = '' !== (string) ( $m['fth'] ?? '' ) ? $m['fth'] : ( in_array( $m['code'], [ 'FT' ], true ) ? $m['gh'] : '' );
$ft_a = '' !== (string) ( $m['fta'] ?? '' ) ? $m['fta'] : ( in_array( $m['code'], [ 'FT' ], true ) ? $m['ga'] : '' );
$h2_h = '' !== (string) $ft_h && '' !== (string) $m['hth'] ? (int) $ft_h - (int) $m['hth'] : '';
$h2_a = '' !== (string) $ft_a && '' !== (string) $m['hta'] ? (int) $ft_a - (int) $m['hta'] : '';
$votes = array_map( 'intval', (array) ( $m['votes'] ?? [] ) );
$vsum = array_sum( $votes );
$corn = (array) ( $m['corners'] ?? [] );
$coach = (array) ( $m['coaches'] ?? [] );
$cmp = function ( $label, $h, $a, $fmt = 'int', $low = false ) {
	$hv = (float) $h;
	$av = (float) $a;
	$t = abs( $hv ) + abs( $av );
	$hp = $t ? round( 100 * abs( $hv ) / $t ) : 50;
	$win = $hv === $av ? '' : ( ( $hv > $av ) xor $low ? 'h' : 'a' );
	$f = function ( $v ) use ( $fmt ) {
		return 'dec' === $fmt
			? number_format( (float) $v, 2, ',', '' )
			: ( 'pct' === $fmt ? (int) $v . '%' : ( 'sgn' === $fmt ? ( $v > 0 ? '+' : '' ) . (int) $v : (int) $v ) );
	};
	return '<div class="ck-cmp-r ' . $win . '"><b>' . esc_html( $f( $h ) ) . '</b><span>' . esc_html( $label )
		. '<i><em style="--w:' . (int) $hp . '%"></em></i></span><b>' . esc_html( $f( $a ) ) . '</b></div>';
};
get_header();
?>
<div class="ck-wrap page">
	<?php echo ck_breadcrumb( [ [ 'Trực tiếp bóng đá', home_url( 'truc-tiep/' ) ], [ $l['name'], $lurl ?: home_url( 'truc-tiep/' ) ], [ $vs, '' ] ] ); ?>

	<div class="ck-layout">
		<div class="ck-layout-main">
			<div class="ck-mtitle">
				<h1>Trực tiếp <?php echo esc_html( $vs ); ?></h1>
				<span><?php echo esc_html( $m['time'] . ' · ' . ck_date_label( $m['date'], true ) ); ?></span>
			</div>

			<?php echo ck_player( $m ); ?>

			<div class="ck-board ck-is-<?php echo esc_attr( $state ); ?>" data-mid="<?php echo (int) $m['id']; ?>" data-eid="<?php echo esc_attr( $m['eid'] ?? '' ); ?>" style="--h:<?php echo (int) ( ( $m['home']['id'] * 47 ) % 360 ); ?>;--a:<?php echo (int) ( ( $m['away']['id'] * 47 ) % 360 ); ?>">
				<div class="ck-board-top">
					<a href="<?php echo esc_url( $lurl ?: home_url( 'truc-tiep/' ) ); ?>"><?php echo ck_img( $l['logo'], $l['name'], 'ck-ll', 20, 'league' ); ?><?php echo esc_html( $l['name'] ); ?></a>
					<span><?php echo esc_html( ck_round_vi( $m['round'] ) ?: ( $m['sport'] ?? '' ) ); ?><?php if ( ! empty( $m['views'] ) ) : ?> · <svg viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg> <?php echo number_format_i18n( $m['views'] ); ?><?php endif; ?></span>
				</div>
				<div class="ck-board-main">
					<div class="ck-board-team"><?php echo ck_img( $m['home']['logo'], $hn, 'ck-tlogo', 84 ); ?><b><?php echo esc_html( $hn ); ?></b><small><?php echo $hs ? 'Hạng ' . (int) $hs['rk'] . ' · ' . (int) $hs['pts'] . ' điểm' : 'Chủ nhà'; ?></small><?php if ( $hs ) : ?><span class="ck-board-form"><?php echo ck_form_html( implode( '', $hs['form'] ) ); ?></span><?php endif; ?></div>
					<div class="ck-board-mid">
						<?php echo ck_status_badge( $m ); ?>
						<div class="ck-board-score"><b data-sh><?php echo $sc ? esc_html( $m['gh'] ) : '-'; ?></b><i>:</i><b data-sa><?php echo $sc ? esc_html( $m['ga'] ) : '-'; ?></b></div>
						<?php if ( '' !== $m['hth'] && null !== $m['hth'] ) : ?><small>Hiệp 1: <?php echo esc_html( $m['hth'] . ' - ' . $m['hta'] ); ?></small><?php endif; ?>
						<?php if ( '' !== $m['pnh'] && null !== $m['pnh'] ) : ?><small>Luân lưu: <?php echo esc_html( $m['pnh'] . ' - ' . $m['pna'] ); ?></small><?php endif; ?>
						<?php if ( 'ns' === $state ) : ?><div class="ck-board-cd" data-countdown="<?php echo (int) $m['ts']; ?>"></div><?php endif; ?>
					</div>
					<div class="ck-board-team"><?php echo ck_img( $m['away']['logo'], $an, 'ck-tlogo', 84 ); ?><b><?php echo esc_html( $an ); ?></b><small><?php echo $as ? 'Hạng ' . (int) $as['rk'] . ' · ' . (int) $as['pts'] . ' điểm' : 'Đội khách'; ?></small><?php if ( $as ) : ?><span class="ck-board-form"><?php echo ck_form_html( implode( '', $as['form'] ) ); ?></span><?php endif; ?></div>
				</div>
				<?php if ( $pred && 'ns' === $state ) : ?>
					<div class="ck-board-prob"><div class="ck-pbar"><i class="ck-h" style="--w:<?php echo (int) $pred['h']; ?>%"></i><i class="ck-d" style="--w:<?php echo (int) $pred['d']; ?>%"></i><i class="ck-a" style="--w:<?php echo (int) $pred['a']; ?>%"></i></div><div class="ck-pbar-l"><span><b><?php echo (int) $pred['h']; ?>%</b>Thắng</span><span><b><?php echo (int) $pred['d']; ?>%</b>Hòa</span><span><b><?php echo (int) $pred['a']; ?>%</b>Thắng</span></div></div>
				<?php endif; ?>
				<div class="ck-board-meta">
					<span><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg><?php echo esc_html( $m['time'] . ' – ' . $dlabel ); ?></span>
					<?php if ( $m['venue'] ) : ?><span><svg viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg><?php echo esc_html( $m['venue'] . ( $m['city'] ? ', ' . $m['city'] : '' ) ); ?></span><?php endif; ?>
					<?php if ( $m['ref'] ) : ?><span><svg viewBox="0 0 24 24"><circle cx="12" cy="7" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>Trọng tài: <?php echo esc_html( $m['ref'] ); ?></span><?php endif; ?>
				</div>
			</div>

			<div class="ck-card ck-mtabs" data-tabs>
				<div class="ck-tabs ck-line" role="tablist">
					<button type="button" class="ck-on" data-tab="info">Tổng quan</button>
					<button type="button" data-tab="stats">Thống kê</button>
					<?php if ( $is_fx ) : ?><button type="button" data-tab="sk">Soi kèo<?php echo $arts ? ' <span>' . count( $arts ) . '</span>' : ''; ?></button><?php endif; ?>
					<?php if ( $hs && $as ) : ?><button type="button" data-tab="cmp">So sánh</button><?php endif; ?>
					<?php if ( $hs || $as || $hm || $am ) : ?><button type="button" data-tab="form">Phong độ</button><?php endif; ?>
					<?php if ( $st ) : ?><button type="button" data-tab="table">BXH</button><?php endif; ?>
					<?php if ( $td['hhist'] || $td['ahist'] ) : ?><button type="button" data-tab="hist">Lịch sử mùa <span><?php echo count( $st['seasons'] ?? [] ); ?></span></button><?php endif; ?>
					<?php if ( $h2h ) : ?><button type="button" data-tab="h2h">Đối đầu <span><?php echo count( $h2h ); ?></span></button><?php endif; ?>
					<?php if ( $hm ) : ?><button type="button" data-tab="hm">Lịch <?php echo esc_html( $hn ); ?> <span><?php echo count( $hm ); ?></span></button><?php endif; ?>
					<?php if ( $am ) : ?><button type="button" data-tab="am">Lịch <?php echo esc_html( $an ); ?> <span><?php echo count( $am ); ?></span></button><?php endif; ?>
					<?php if ( $same ) : ?><button type="button" data-tab="same">Cùng giải <span><?php echo count( $same ); ?></span></button><?php endif; ?>
					<?php if ( ! empty( $m['streams'] ) ) : ?><button type="button" data-tab="blv">Bình luận viên <span><?php echo count( $blvs ); ?></span></button><?php endif; ?>
					<?php if ( $lfull || $lmap ) : ?><button type="button" data-tab="lg">Giải đấu</button><?php endif; ?>
				</div>

				<div data-pane="info">
					<div class="ck-prose">
						<h2>Xem trực tiếp <?php echo esc_html( $vs ); ?> lúc <?php echo esc_html( $m['time'] ); ?> ngày <?php echo esc_html( $dlabel ); ?></h2>
						<p>Trận đấu giữa <strong><?php echo esc_html( $hn ); ?></strong> và <strong><?php echo esc_html( $an ); ?></strong> thuộc khuôn khổ <?php echo $lurl ? '<a href="' . esc_url( $lurl ) . '">' . esc_html( $l['name'] ) . '</a>' : '<strong>' . esc_html( $l['name'] ) . '</strong>'; ?><?php echo $m['round'] ? ' (' . esc_html( ck_round_vi( $m['round'] ) ) . ')' : ''; ?> <?php echo esc_html( [ 'ft' => 'đã diễn ra', 'live' => 'đang diễn ra, bóng lăn' ][ $state ] ?? 'sẽ diễn ra' ); ?> lúc <strong><?php echo esc_html( $m['time'] ); ?></strong> ngày <strong><?php echo esc_html( $dlabel ); ?></strong> (giờ Việt Nam)<?php echo $m['venue'] ? ' trên sân ' . esc_html( $m['venue'] ) : ''; ?>.<?php if ( 'ft' === $state && $sc ) : ?> Chung cuộc <strong><?php echo esc_html( $hn . ' ' . $m['gh'] . ' - ' . $m['ga'] . ' ' . $an ); ?></strong>.<?php endif; ?></p>
						<?php if ( $hs && $as ) : ?><p>Trước trận, <?php echo esc_html( $hn ); ?> đứng thứ <?php echo (int) $hs['rk']; ?> (<?php echo (int) $hs['pts']; ?> điểm, phong độ <?php echo esc_html( ck_form_vi( $hs['form'] ) ); ?>) còn <?php echo esc_html( $an ); ?> đứng thứ <?php echo (int) $as['rk']; ?> (<?php echo (int) $as['pts']; ?> điểm, phong độ <?php echo esc_html( ck_form_vi( $as['form'] ) ); ?>) trên bảng xếp hạng <?php echo esc_html( $l['name'] ); ?>.</p><?php endif; ?>
						<?php if ( $blvs ) : ?><p>Trận đấu được bình luận trực tiếp bởi <strong><?php echo esc_html( implode( ', ', $blvs ) ); ?></strong> – chọn bình luận viên yêu thích ngay dưới trình phát.</p><?php endif; ?>
						<?php if ( 'ft' !== $state ) : ?><p><?php echo esc_html( $brand . ( $blvs ? ' mở phòng xem trận này kèm bình luận tiếng Việt' . ( 'live' === $state ? '. ' : ', thường trước giờ bóng lăn 15 phút. ' ) : ' chưa có phòng bình luận cho trận này. ' ) ); ?>Tỉ số và phút thi đấu được cập nhật ngay trên trang, không cần tải lại.</p><?php endif; ?>
					</div>
					<?php if ( ! empty( $m['vid_id'] ) ) : ?>
						<figure class="ck-venue">
							<img src="<?php echo esc_url( ck_venue_img( $m['vid_id'] ) ); ?>" alt="Sân <?php echo esc_attr( $m['venue'] ); ?>" width="480" height="270" loading="lazy" decoding="async" onerror="this.closest('figure').remove()">
							<figcaption><b><?php echo esc_html( $m['venue'] ); ?></b><?php echo $m['city'] ? '<small>' . esc_html( $m['city'] ) . '</small>' : ''; ?></figcaption>
						</figure>
					<?php endif; ?>
					<table class="ck-dtable">
						<tbody>
							<tr><th>Giải đấu</th><td><?php echo $lurl ? '<a href="' . esc_url( $lurl ) . '">' . esc_html( $l['name'] ) . '</a>' : esc_html( $l['name'] ); ?><?php echo ! empty( $l['name_en'] ) && $l['name_en'] !== $l['name'] ? ' <small>(' . esc_html( $l['name_en'] ) . ')</small>' : ''; ?></td></tr>
							<?php if ( ! empty( $l['country'] ) ) : ?><tr><th>Quốc gia</th><td><?php if ( ! empty( $l['flag'] ) ) : ?><img class="ck-flag" src="<?php echo esc_url( $l['flag'] ); ?>" alt="<?php echo esc_attr( 'Cờ ' . ( $l['country'] ?? '' ) ); ?>" width="18" height="12"> <?php endif; ?><?php echo esc_html( $l['country'] ); ?></td></tr><?php endif; ?>
							<?php if ( $is_fx ) : ?><tr><th>Mùa giải</th><td><?php echo esc_html( CK_API::season( (int) $l['id'], (int) $m['season'] ) ); ?></td></tr><?php endif; ?>
							<tr><th>Vòng đấu</th><td><?php echo esc_html( ck_round_vi( $m['round'] ) ?: '—' ); ?></td></tr>
							<?php if ( ! $is_fx ) : ?><tr><th>Môn thể thao</th><td><?php echo esc_html( $m['sport'] ?? '' ); ?></td></tr><?php endif; ?>
							<tr><th>Giờ bóng lăn</th><td><?php echo esc_html( wp_date( 'H:i', $m['ts'] ) . ' – ' . ck_weekday( $m['date'] ) . ', ' . $dlabel ); ?> <small>(GMT+7)</small></td></tr>
							<tr><th>Trạng thái</th><td><?php echo ck_status_badge( $m ); ?></td></tr>
							<?php if ( ! empty( $m['el'] ) ) : ?><tr><th>Phút thi đấu</th><td><?php echo esc_html( $m['el'] . ( $m['ex'] ? '+' . $m['ex'] : '' ) ); ?>'</td></tr><?php endif; ?>
							<tr><th>Tỉ số</th><td><b><?php echo $sc ? esc_html( $m['gh'] . ' - ' . $m['ga'] ) : 'Chưa bắt đầu'; ?></b><?php echo '' !== (string) $m['hth'] ? ' <small>(Hiệp 1: ' . esc_html( $m['hth'] . '-' . $m['hta'] ) . ')</small>' : ''; ?></td></tr>
							<?php if ( 'ft' === $state && '' !== (string) ( $m['hw'] ?? '' ) ) : ?><tr><th>Kết quả</th><td><?php echo 1 === (int) $m['hw'] ? esc_html( $hn ) . ' thắng' : ( 1 === (int) $m['aw'] ? esc_html( $an ) . ' thắng' : 'Hòa' ); ?></td></tr><?php endif; ?>
							<tr><th>Sân vận động</th><td><?php echo esc_html( $m['venue'] ?: '—' ); ?></td></tr>
							<tr><th>Thành phố</th><td><?php echo esc_html( $m['city'] ?: '—' ); ?></td></tr>
							<tr><th>Trọng tài</th><td><?php echo esc_html( $m['ref'] ?: 'Đang cập nhật' ); ?></td></tr>
							<?php if ( array_filter( $coach ) ) : ?><tr><th>Huấn luyện viên</th><td><?php echo esc_html( ( $coach[0] ?: '—' ) . ' (' . $hn . ') · ' . ( $coach[1] ?: '—' ) . ' (' . $an . ')' ); ?></td></tr><?php endif; ?>
							<?php if ( $blvs ) : ?><tr><th>Bình luận viên</th><td><?php echo esc_html( implode( ', ', $blvs ) ); ?></td></tr><?php endif; ?>
							<?php if ( ! empty( $m['views'] ) ) : ?><tr><th>Lượt xem phòng live</th><td><?php echo number_format_i18n( $m['views'] ); ?></td></tr><?php endif; ?>
							<?php if ( $tags ) : ?><tr><th>Nhãn</th><td><?php
							foreach ( $tags as $t ) {
								echo '<span class="ck-tagc">' . esc_html( $tag_vi[ $t ] ?? $t ) . '</span>';
							}
							?></td></tr><?php endif; ?>
						</tbody>
					</table>
				</div>

				<div data-pane="stats" hidden>
					<h3 class="ck-ph3">Tỉ số theo giai đoạn</h3>
					<div class="ck-tscroll"><table class="ck-xtable">
						<thead><tr><th class="ck-l">Đội</th><th>Hiệp 1</th><th>Hiệp 2</th><th>90 phút</th><th>Hiệp phụ</th><th>Luân lưu</th><th>Chung cuộc</th></tr></thead>
						<tbody>
							<tr><td class="ck-l"><?php echo ck_img( $m['home']['logo'], $hn, 'ck-tl', 20 ) . esc_html( $hn ); ?></td><td><?php echo esc_html( $val( $m['hth'] ) ); ?></td><td><?php echo esc_html( $val( $h2_h ) ); ?></td><td><?php echo esc_html( $val( $ft_h ) ); ?></td><td><?php echo esc_html( $val( $m['eth'] ?? '' ) ); ?></td><td><?php echo esc_html( $val( $m['pnh'] ) ); ?></td><td><b><?php echo esc_html( $sc ? $m['gh'] : '—' ); ?></b></td></tr>
							<tr><td class="ck-l"><?php echo ck_img( $m['away']['logo'], $an, 'ck-tl', 20 ) . esc_html( $an ); ?></td><td><?php echo esc_html( $val( $m['hta'] ) ); ?></td><td><?php echo esc_html( $val( $h2_a ) ); ?></td><td><?php echo esc_html( $val( $ft_a ) ); ?></td><td><?php echo esc_html( $val( $m['eta'] ?? '' ) ); ?></td><td><?php echo esc_html( $val( $m['pna'] ) ); ?></td><td><b><?php echo esc_html( $sc ? $m['ga'] : '—' ); ?></b></td></tr>
						</tbody>
					</table></div>

					<?php if ( $corn || $vsum || ! empty( $m['views'] ) ) : ?>
						<h3 class="ck-ph3">Thông số trận đấu</h3>
						<div class="ck-cmp">
							<div class="ck-cmp-h"><span><?php echo ck_img( $m['home']['logo'], $hn, 'ck-tl', 22 ) . esc_html( $hn ); ?></span><span><?php echo esc_html( $an ) . ck_img( $m['away']['logo'], $an, 'ck-tl', 22 ); ?></span></div>
							<?php
							if ( $sc ) {
								echo $cmp( 'Bàn thắng', $m['gh'], $m['ga'] );
							}
							?>
							<?php
							if ( '' !== (string) $m['hth'] ) {
								echo $cmp( 'Bàn thắng hiệp 1', $m['hth'], $m['hta'] );
							}
							?>
							<?php
							if ( '' !== (string) $h2_h ) {
								echo $cmp( 'Bàn thắng hiệp 2', $h2_h, $h2_a );
							}
							?>
							<?php
							if ( count( $corn ) >= 2 ) {
								echo $cmp( 'Phạt góc', $corn[0], $corn[1] );
							}
							?>
							<?php
							if ( $vsum && count( $votes ) >= 3 ) {
								echo $cmp( 'Bình chọn thắng', $votes[0], $votes[2] );
							}
							?>
						</div>
						<?php if ( $vsum && count( $votes ) >= 3 ) : ?>
							<h3 class="ck-ph3">Khán giả bình chọn <small><?php echo number_format_i18n( $vsum ); ?> lượt</small></h3>
							<div class="ck-pbox-1x2"><div class="ck-pbar"><i class="ck-h" style="--w:<?php echo round( 100 * $votes[0] / $vsum ); ?>%"></i><i class="ck-d" style="--w:<?php echo round( 100 * $votes[1] / $vsum ); ?>%"></i><i class="ck-a" style="--w:<?php echo round( 100 * $votes[2] / $vsum ); ?>%"></i></div><div class="ck-pbar-l"><span><b><?php echo round( 100 * $votes[0] / $vsum ); ?>%</b><?php echo esc_html( $hn ); ?> (<?php echo number_format_i18n( $votes[0] ); ?>)</span><span><b><?php echo round( 100 * $votes[1] / $vsum ); ?>%</b>Hòa (<?php echo number_format_i18n( $votes[1] ); ?>)</span><span><b><?php echo round( 100 * $votes[2] / $vsum ); ?>%</b><?php echo esc_html( $an ); ?> (<?php echo number_format_i18n( $votes[2] ); ?>)</span></div></div>
						<?php endif; ?>
					<?php endif; ?>

					<h3 class="ck-ph3">Mốc thời gian</h3>
					<table class="ck-dtable">
						<tbody>
							<tr><th>Giờ bóng lăn dự kiến</th><td><?php echo esc_html( wp_date( 'H:i:s d/m/Y', $m['ts'] ) ); ?></td></tr>
							<tr><th>Bắt đầu hiệp 1</th><td><?php echo ! empty( $m['p1'] ) ? esc_html( wp_date( 'H:i:s d/m/Y', $m['p1'] ) ) : '—'; ?></td></tr>
							<tr><th>Bắt đầu hiệp 2</th><td><?php echo ! empty( $m['p2'] ) ? esc_html( wp_date( 'H:i:s d/m/Y', $m['p2'] ) ) : '—'; ?></td></tr>
							<tr><th>Phút / bù giờ</th><td><?php echo esc_html( ( '' !== (string) $m['el'] ? $m['el'] . "'" : '—' ) . ( ! empty( $m['ex'] ) ? ' +' . $m['ex'] : '' ) ); ?></td></tr>
							<tr><th>Trạng thái gốc</th><td><?php echo esc_html( ( $m['status'] ?: '—' ) . ' (' . $m['code'] . ')' ); ?></td></tr>
						</tbody>
					</table>
				</div>

				<?php if ( $is_fx ) : ?>
				<div data-pane="sk" hidden>
					<?php if ( $arts ) : ?>
						<h3 class="ck-ph3">Bài soi kèo</h3>
						<div class="ck-skgrid"><?php
						foreach ( $arts as $p ) {
							echo ck_sk_card( $p, $m );
						}
						?></div>
						<?php
						foreach ( $arts as $p ) :
							$tips = ck_sk_tips( $p->ID );
							if ( ! $tips ) {
								continue;
							}
							?>
							<table class="ck-dtable"><tbody><?php foreach ( $tips as $t ) : ?><tr><th><?php echo esc_html( $t['label'] ); ?></th><td><b><?php echo esc_html( $t['value'] ); ?></b></td></tr><?php endforeach; ?></tbody></table>
						<?php endforeach; ?>
					<?php endif; ?>
					<?php if ( $pred ) : ?>
						<h3 class="ck-ph3">Mô hình dự đoán <?php echo esc_html( $brand ); ?><?php if ( 'ft' === $state ) : ?> <small>trận đã kết thúc – tính lại theo BXH hiện tại để tham khảo</small><?php endif; ?></h3>
						<?php echo ck_predict_box( $m, $pred ); ?>
					<?php endif; ?>
					<div class="ck-prose ck-sk-auto"><?php echo ck_auto_preview( $m ); ?></div>
					<p><a class="ck-btn ck-ghost" href="<?php echo esc_url( ck_sk_url() ); ?>">Xem tất cả bài soi kèo →</a></p>
				</div>
				<?php endif; ?>

				<?php if ( $hs && $as ) : ?>
				<div data-pane="cmp" hidden>
					<div class="ck-cmp">
						<div class="ck-cmp-h"><span><?php echo ck_img( $m['home']['logo'], $hn, 'ck-tl', 22 ) . esc_html( $hn ); ?></span><span><?php echo esc_html( $an ) . ck_img( $m['away']['logo'], $an, 'ck-tl', 22 ); ?></span></div>
						<?php
						echo $cmp( 'Thứ hạng', $hs['rk'], $as['rk'], 'int', true );
						echo $cmp( 'Điểm', $hs['pts'], $as['pts'] );
						echo $cmp( 'Số trận', $hs['pl'], $as['pl'] );
						echo $cmp( 'Thắng', $hs['w'], $as['w'] );
						echo $cmp( 'Hòa', $hs['d'], $as['d'] );
						echo $cmp( 'Thua', $hs['l'], $as['l'], 'int', true );
						echo $cmp( 'Bàn thắng', $hs['gf'], $as['gf'] );
						echo $cmp( 'Bàn thua', $hs['ga'], $as['ga'], 'int', true );
						echo $cmp( 'Hiệu số', $hs['gd'], $as['gd'], 'sgn' );
						echo $cmp( 'Điểm / trận', $hs['ppg'], $as['ppg'], 'dec' );
						echo $cmp( 'Bàn thắng / trận', $hs['gfpg'], $as['gfpg'], 'dec' );
						echo $cmp( 'Bàn thua / trận', $hs['gapg'], $as['gapg'], 'dec', true );
						echo $cmp( 'Tỉ lệ thắng', $hs['wpct'], $as['wpct'], 'pct' );
						echo $cmp( 'Tỉ lệ hòa', $hs['dpct'], $as['dpct'], 'pct' );
						echo $cmp( 'Tỉ lệ thua', $hs['lpct'], $as['lpct'], 'pct', true );
						echo $cmp( 'Điểm 5 trận gần nhất', $hs['fpts'], $as['fpts'] );
						?>
					</div>
					<table class="ck-dtable ck-two">
						<thead><tr><th></th><th><?php echo esc_html( $hn ); ?></th><th><?php echo esc_html( $an ); ?></th></tr></thead>
						<tbody>
							<tr><th>Giai đoạn</th><td><?php echo esc_html( $hs['group'] ); ?></td><td><?php echo esc_html( $as['group'] ); ?></td></tr>
							<tr><th>Phong độ</th><td><span class="ck-fl"><?php echo ck_form_html( implode( '', $hs['form'] ) ); ?></span></td><td><span class="ck-fl"><?php echo ck_form_html( implode( '', $as['form'] ) ); ?></span></td></tr>
							<tr><th>Khu vực BXH</th><td><?php echo esc_html( ck_desc_vi( $hs['desc'] ) ?: '—' ); ?></td><td><?php echo esc_html( ck_desc_vi( $as['desc'] ) ?: '—' ); ?></td></tr>
							<?php if ( array_filter( $coach ) ) : ?><tr><th>HLV</th><td><?php echo esc_html( $coach[0] ?: '—' ); ?></td><td><?php echo esc_html( $coach[1] ?: '—' ); ?></td></tr><?php endif; ?>
							<?php
							$hh = count( $td['hhist'] );
							$ah = count( $td['ahist'] );
							?>
							<tr><th>Số mùa ở giải</th><td><?php echo (int) $hh; ?></td><td><?php echo (int) $ah; ?></td></tr>
							<?php
							$best = function ( $hist ) {
								$b = null;
								foreach ( $hist as $y => $r ) {
									if ( ! $b || $r['rk'] < $b[1] ) {
										$b = [ $y, $r['rk'] ];
									}
								}
								return $b ? 'Hạng ' . $b[1] . ' (' . $b[0] . ')' : '—';
							};
							?>
							<tr><th>Thành tích tốt nhất</th><td><?php echo esc_html( $best( $td['hhist'] ) ); ?></td><td><?php echo esc_html( $best( $td['ahist'] ) ); ?></td></tr>
						</tbody>
					</table>
					<?php if ( count( $td['hrows'] ) > 1 || count( $td['arows'] ) > 1 ) : ?>
						<h3 class="ck-ph3">Theo từng giai đoạn mùa <?php echo esc_html( CK_API::season( (int) $l['id'], (int) $st['season'] ) ); ?></h3>
						<div class="ck-tscroll"><table class="ck-xtable">
							<thead><tr><th class="ck-l">Đội</th><th class="ck-l">Giai đoạn</th><th>Hạng</th><th>Tr</th><th>T-H-B</th><th>BT</th><th>Đ</th><th>Phong độ</th></tr></thead>
							<tbody>
							<?php
							foreach ( [ [ $m['home'], $td['hrows'] ], [ $m['away'], $td['arows'] ] ] as $x ) :
								foreach ( $x[1] as $g => $r ) :
									?>
								<tr><td class="ck-l"><?php echo ck_img( $x[0]['logo'], $x[0]['name'], 'ck-tl', 18 ) . esc_html( $x[0]['name'] ); ?></td><td class="ck-l"><?php echo esc_html( $g ); ?></td><td><b><?php echo (int) $r['rk']; ?></b>/<?php echo (int) $r['size']; ?></td><td><?php echo (int) $r['pl']; ?></td><td><?php echo (int) $r['w'] . '-' . (int) $r['d'] . '-' . (int) $r['l']; ?></td><td><?php echo (int) $r['gf'] . ':' . (int) $r['ga']; ?></td><td><b><?php echo (int) $r['pts']; ?></b></td><td><span class="ck-fl"><?php echo ck_form_html( $r['form'] ); ?></span></td></tr>
							<?php
							endforeach;
						endforeach;
						?>
							</tbody>
						</table></div>
					<?php endif; ?>
				</div>
				<?php endif; ?>

				<?php if ( $hs || $as || $hm || $am ) : ?>
				<div data-pane="form" hidden>
					<div class="ck-fgrid">
						<?php
						foreach ( [ [ $m['home'], $hs, $hm ], [ $m['away'], $as, $am ] ] as $x ) :
							list( $team, $s, $list ) = $x;
							$past = array_values( array_filter( $list, function ( $y ) { return ck_is_done( $y ); } ) );
							$next = array_values( array_filter(
								$list,
								function ( $y ) { return 'ns' === ck_state( $y ) || ck_is_live( $y ); }
							) );
							?>
							<div class="ck-fcol">
								<div class="ck-fcol-h"><?php echo ck_img( $team['logo'], $team['name'], 'ck-tl', 32 ); ?><b><?php echo esc_html( $team['name'] ); ?></b></div>
								<?php if ( $s ) : ?>
									<div class="ck-fcol-form"><span class="ck-fl ck-big"><?php echo ck_form_html( implode( '', $s['form'] ) ); ?></span><small><?php echo (int) $s['fpts']; ?>/15 điểm · mới nhất bên trái</small></div>
									<ul class="ck-fcol-s">
										<li><span>Thắng / Hòa / Thua</span><b><?php echo (int) $s['w'] . ' / ' . (int) $s['d'] . ' / ' . (int) $s['l']; ?></b></li>
										<li><span>Ghi / thủng lưới</span><b><?php echo (int) $s['gf'] . ' / ' . (int) $s['ga']; ?></b></li>
										<li><span>TB ghi bàn / trận</span><b><?php echo esc_html( number_format( $s['gfpg'], 2, ',', '' ) ); ?></b></li>
										<li><span>TB thủng lưới / trận</span><b><?php echo esc_html( number_format( $s['gapg'], 2, ',', '' ) ); ?></b></li>
									</ul>
								<?php endif; ?>
								<?php if ( $past ) : ?><h4>Kết quả gần đây</h4><div class="ck-lgroup-b"><?php
								foreach ( array_slice( array_reverse( $past ), 0, 5 ) as $y ) {
									echo ck_match_row( $y );
								}
								?></div><?php endif; ?>
								<?php if ( $next ) : ?><h4>Trận sắp tới</h4><div class="ck-lgroup-b"><?php
								foreach ( array_slice( $next, 0, 5 ) as $y ) {
									echo ck_match_row( $y );
								}
								?></div><?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
				<?php endif; ?>

				<?php if ( $st ) : ?>
				<div data-pane="table" hidden>
					<div class="ck-ptool">
						<b>BXH <?php echo esc_html( $l['name'] ); ?> mùa <?php echo esc_html( CK_API::season( (int) $l['id'], (int) $st['season'] ) ); ?></b>
						<?php if ( count( $st['seasons'] ) > 1 ) : ?>
							<label class="ck-selw"><span>Mùa khác</span><select data-goto>
								<?php foreach ( $st['seasons'] as $y ) : ?><option value="<?php echo esc_url( add_query_arg( 'mua', $y, ck_url_standings( $l ) ) ); ?>" <?php selected( $y, $st['season'] ); ?>><?php echo esc_html( CK_API::season( (int) $l['id'], (int) $y, (int) max( $st['seasons'] ) ) ); ?></option><?php endforeach; ?>
							</select></label>
						<?php endif; ?>
					</div>
					<?php echo ck_standings_table( $st, [ $m['home']['id'], $m['away']['id'] ] ); ?>
				</div>
				<?php endif; ?>

				<?php if ( $td['hhist'] || $td['ahist'] ) : ?>
				<div data-pane="hist" hidden>
					<h3 class="ck-ph3">Thành tích qua các mùa tại <?php echo esc_html( $l['name'] ); ?></h3>
					<div class="ck-tscroll"><table class="ck-xtable">
						<thead>
							<tr><th rowspan="2">Mùa</th><th colspan="4"><?php echo esc_html( $hn ); ?></th><th colspan="4"><?php echo esc_html( $an ); ?></th></tr>
							<tr><th>Hạng</th><th>T-H-B</th><th>BT</th><th>Đ</th><th>Hạng</th><th>T-H-B</th><th>BT</th><th>Đ</th></tr>
						</thead>
						<tbody>
						<?php
						foreach ( $st['seasons'] as $y ) :
							$a = $td['hhist'][ $y ] ?? null;
							$b = $td['ahist'][ $y ] ?? null;
							$cell = function ( $r ) {
								if ( ! $r ) {
									return '<td colspan="4" class="ck-na">Không dự giải</td>';
								}
								return '<td><b class="ck-rk ' . esc_attr( ck_zone( $r['desc'] ) ) . '">' . (int) $r['rk'] . '</b><small>/'
									. (int) $r['size'] . '</small></td><td>' . (int) $r['w'] . '-' . (int) $r['d'] . '-' . (int) $r['l']
									. '</td><td>' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td><td><b>' . (int) $r['pts'] . '</b></td>';
							};
							?>
							<tr><td><a href="<?php echo esc_url( add_query_arg( 'mua', $y, ck_url_standings( $l ) ) ); ?>"><?php echo esc_html( CK_API::season( (int) $l['id'], (int) $y, (int) max( $st['seasons'] ) ) ); ?></a></td><?php echo $cell( $a ) . $cell( $b ); ?></tr>
						<?php endforeach; ?>
						</tbody>
					</table></div>
				</div>
				<?php endif; ?>

				<?php if ( $h2h ) : ?>
					<div data-pane="h2h" hidden>
						<h3 class="ck-ph3">Đối đầu <?php echo esc_html( $vs ); ?> gần đây</h3>
						<div class="ck-lgroup-b"><?php
						foreach ( array_reverse( $h2h ) as $y ) {
							echo ck_match_row( $y );
						}
						?></div>
					</div>
				<?php endif; ?>

				<?php
				foreach ( [ 'hm' => [ $hm, $hn ], 'am' => [ $am, $an ] ] as $k => $x ) :
					if ( ! $x[0] ) {
						continue;
					}
					?>
					<div data-pane="<?php echo esc_attr( $k ); ?>" hidden>
						<h3 class="ck-ph3">Lịch thi đấu &amp; kết quả <?php echo esc_html( $x[1] ); ?></h3>
						<?php
						$byd = [];
						foreach ( $x[0] as $y ) {
							$byd[ $y['date'] ][] = $y;
						}
						foreach ( $byd as $d => $ms ) {
							echo '<h4 class="ck-dhead">' . esc_html( ck_date_label( $d, true ) )
								. '</h4><div class="ck-lgroup-b">';
							foreach ( $ms as $y ) {
								echo ck_match_row( $y );
							}
							echo '</div>';
						}
						?>
					</div>
				<?php endforeach; ?>

				<?php if ( $same ) : ?>
					<div data-pane="same" hidden><?php echo ck_groups_html( array_slice( $same, 0, 60 ) ); ?></div>
				<?php endif; ?>

				<?php if ( ! empty( $m['streams'] ) ) : ?>
				<div data-pane="blv" hidden>
					<div class="ck-tscroll"><table class="ck-xtable">
						<thead><tr><th class="ck-l">Bình luận viên</th><th>Chất lượng</th><th>Định dạng</th><th></th></tr></thead>
						<tbody>
						<?php foreach ( $m['streams'] as $i => $s ) : ?>
							<tr><td class="ck-l"><i class="ck-ico ck-ico-mic"></i> <?php echo esc_html( preg_replace( '/ · (HD|SD)$/', '', $s['label'] ) ); ?></td><td><span class="ck-tagc"><?php echo esc_html( $s['q'] ?? 'HD' ); ?></span></td><td><?php echo esc_html( strtoupper( $s['type'] ) ); ?></td><td><button type="button" class="ck-btn-mini" data-play-src="<?php echo (int) $i; ?>">Xem</button></td></tr>
						<?php endforeach; ?>
						</tbody>
					</table></div>
					<p class="ck-note">Chọn bình luận viên để chuyển nguồn phát ngay trên trình phát phía trên.</p>
				</div>
				<?php endif; ?>

				<?php
				if ( $lfull || $lmap ) :
					$li = $lmap ?: $lfull;
					?>
				<div data-pane="lg" hidden>
					<div class="ck-lginfo">
						<?php echo ck_img( $li['logo'], $li['name'], 'ck-lginfo-logo', 72, 'league' ); ?>
						<div>
							<b><?php echo esc_html( $li['name'] ); ?></b>
							<small><?php echo esc_html( trim( ( $li['name_en'] ?? '' ) . ' · ' . ( $li['country'] ?? '' ), ' ·' ) ); ?></small>
						</div>
					</div>
					<table class="ck-dtable">
						<tbody>
							<tr><th>Tên gốc</th><td><?php echo esc_html( $li['name_en'] ?? $li['name'] ); ?></td></tr>
							<tr><th>Quốc gia</th><td><?php if ( ! empty( $li['flag'] ) ) : ?><img class="ck-flag" src="<?php echo esc_url( $li['flag'] ); ?>" alt="<?php echo esc_attr( 'Cờ ' . ( $li['country'] ?? '' ) ); ?>" width="18" height="12"> <?php endif; ?><?php echo esc_html( ( $li['country'] ?? '' ) . ( ! empty( $li['country_en'] ) ? ' (' . $li['country_en'] . ')' : '' ) ); ?></td></tr>
							<?php if ( ! empty( $lfull['type'] ) ) : ?><tr><th>Thể thức</th><td><?php echo esc_html( 'Cup' === $lfull['type'] ? 'Cúp' : 'Giải vô địch (League)' ); ?></td></tr><?php endif; ?>
							<tr><th>Mùa hiện tại</th><td><?php echo esc_html( CK_API::season( (int) $l['id'], (int) ( $st['season'] ?? ( $lfull['season'] ?? $m['season'] ) ) ) ); ?></td></tr>
							<?php if ( ! empty( $lmap['years'] ) ) : ?><tr><th>Các mùa có BXH</th><td class="ck-yrs"><?php
							foreach ( $lmap['years'] as $y ) {
								echo '<a href="' . esc_url( add_query_arg( 'mua', $y, ck_url_standings( $l ) ) ) . '">'
									. esc_html( CK_API::season( (int) $l['id'], (int) $y, (int) max( $lmap['years'] ) ) ) . '</a>';
							}
							?></td></tr><?php endif; ?>
							<?php if ( $st ) : ?><tr><th>Số đội</th><td><?php echo count( $st['teams'] ); ?> đội (qua <?php echo count( $st['seasons'] ); ?> mùa)</td></tr><?php endif; ?>
							<?php if ( $st ) : ?><tr><th>Giai đoạn mùa này</th><td><?php echo esc_html( implode( ' · ', array_map( 'trim', array_keys( $st['groups'] ) ) ) ); ?></td></tr><?php endif; ?>
							<?php if ( ! empty( $st['meta']['updated_at'] ) ) : ?><tr><th>Cập nhật BXH</th><td><?php echo esc_html( ck_updated( $st['meta']['updated_at'] ) ); ?></td></tr><?php endif; ?>
							<tr><th>Trận 3 ngày qua → 7 ngày tới</th><td><?php echo count( $same ) + 1; ?> trận</td></tr>
						</tbody>
					</table>
					<p class="ck-btns"><?php if ( $lurl ) : ?><a class="ck-btn" href="<?php echo esc_url( $lurl ); ?>">Trang giải đấu</a><?php endif; ?><?php if ( $st ) : ?><a class="ck-btn ck-ghost" href="<?php echo esc_url( ck_url_standings( $l ) ); ?>">Bảng xếp hạng đầy đủ</a><?php endif; ?></p>
				</div>
				<?php endif; ?>
			</div>
		</div>
		<aside class="ck-layout-side">
			<?php echo ckc_chat_box( CK_CHAT_ROOM, ck_url_match( $m ) ); ?>
			<?php get_template_part( 'parts/side-live', null, [ 'exclude' => $m['id'], 'exclude_ev' => $m['eid'] ?? '' ] ); ?>
			<?php get_template_part( 'parts/side-soikeo', null, [ 'exclude' => wp_list_pluck( $arts, 'ID' ) ] ); ?>
			<?php
			if ( $st ) {
				get_template_part( 'parts/side-standings', null, [
					'leagues' => [ $lfull ?: $lmap ],
					'highlight' => [ $m['home']['id'], $m['away']['id'] ],
					'title' => 'BXH ' . $l['name']
				] );
			}
			?>
		</aside>
	</div>
</div>
<?php
get_footer();
