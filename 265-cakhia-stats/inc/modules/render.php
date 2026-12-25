<?php
defined( 'ABSPATH' ) || exit;

function ckst_slug( $s ) {
	return sanitize_title( remove_accents( $s ) );
}

function ckst_url_match( $m ) {
	$code = ! empty( $m['id'] ) ? $m['id'] : ( $m['eid'] ?? '' );
	$l    = $m['league'] ?? [];
	$slug = trim(
		ckst_slug( isset( CKST_VIET_LEAGUES[ $l['id'] ?? 0 ] ) ? $l['name_en'] : ( $l['name'] ?? '' ) ) . '-' . ckst_slug( $m['home']['name'] . ' vs ' . $m['away']['name'] ),
		'-'
	);
	return home_url( 'truc-tiep-bong-da/' . $slug . '-' . $code . '/' );
}

function ckst_url_league( $l ) {
	return home_url( 'giai-dau/' . ckst_slug( $l['name_en'] ?? $l['name'] ) . '-' . $l['id'] . '/' );
}

function ckst_url_standings( $l ) {
	return home_url( 'bang-xep-hang/' . ckst_slug( $l['name_en'] ?? $l['name'] ) . '-' . $l['id'] . '/' );
}

function ckst_img( $src, $alt, $class = '', $size = 40, $kind = 'team' ) {
	$ph = 'team' === $kind ? 'data-fb="team"' : 'data-fb="league"';
	if ( ! $src ) {
		return '<span class="ckst-ph ckst-ph-' . esc_attr( $kind ) . ' ckst-size-' . (int) $size . ' ' . esc_attr( $class )
			. '">' . esc_html( mb_substr( $alt, 0, 1 ) ) . '</span>';
	}
	return sprintf(
		'<img src="%s" alt="%s" class="%s" width="%d" height="%d" loading="lazy" decoding="async" %s>',
		esc_url( $src ),
		esc_attr( $alt ),
		esc_attr( $class ),
		$size,
		$size,
		$ph
	);
}

function ckst_round_vi( $r ) {
	if ( ! $r ) {
		return '';
	}
	$map = [
		'/^Regular Season - (\d+)$/i' => 'Vòng $1',
		'/^Regular Season$/i' => 'Vòng chính',
		'/^League Stage - (\d+)$/i' => 'Vòng phân hạng - Lượt $1',
		'/^Group Stage - (\d+)$/i' => 'Vòng bảng - Lượt $1',
		'/^Group ([A-Z]) - (\d+)$/i' => 'Bảng $1 - Lượt $2',
		'/^Round of 16$/i' => 'Vòng 1/8',
		'/^Round of 32$/i' => 'Vòng 1/16',
		'/^Quarter-finals$/i' => 'Tứ kết',
		'/^Semi-finals$/i' => 'Bán kết',
		'/^Final$/i' => 'Chung kết',
		'/^(\d+)(st|nd|rd|th) Round$/i' => 'Vòng $1',
		'/^Play-offs$/i' => 'Play-off',
	];
	foreach ( $map as $re => $rep ) {
		if ( preg_match( $re, $r ) ) {
			return preg_replace( $re, $rep, $r );
		}
	}
	return $r;
}

function ckst_weekday( $date ) {
	$w = [ 'CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7' ];
	return $w[ (int) wp_date( 'w', strtotime( $date . ' 12:00:00' ) ) ];
}

function ckst_date_label( $date, $long = false ) {
	$today = wp_date( 'Y-m-d' );
	$t = strtotime( $date . ' 12:00:00' );
	$diff = (int) round( ( $t - strtotime( $today . ' 12:00:00' ) ) / DAY_IN_SECONDS );
	$dm = gmdate( 'd/m', $t );
	if ( 0 === $diff ) {
		return $long ? 'Hôm nay, ' . $dm : 'Hôm nay';
	}
	if ( 1 === $diff ) {
		return $long ? 'Ngày mai, ' . $dm : 'Ngày mai';
	}
	if ( -1 === $diff ) {
		return $long ? 'Hôm qua, ' . $dm : 'Hôm qua';
	}
	return ckst_weekday( $date ) . ', ' . $dm;
}

function ckst_minute( $m ) {
	if ( 'HT' === $m['code'] ) {
		return 'HT';
	}
	if ( '' === $m['el'] || null === $m['el'] ) {
		return 'LIVE';
	}
	return $m['el'] . ( $m['ex'] ? '+' . $m['ex'] : '' ) . "'";
}

function ckst_status_text( $m, $short = false ) {
	if ( $short ) {
		$s = [
			'HT' => 'HT',
			'FT' => 'KT',
			'AET' => 'KT',
			'PEN' => 'KT',
			'SUSP' => 'Dừng',
			'INT' => 'Dừng',
			'PST' => 'Hoãn',
			'CANC' => 'Huỷ',
			'ABD' => 'Huỷ',
			'BT' => 'Nghỉ',
			'P' => 'Pen'
		];
		if ( isset( $s[ $m['code'] ] ) ) {
			return $s[ $m['code'] ];
		}
	}
	$map = [
		'HT' => 'Nghỉ giữa hiệp',
		'FT' => 'Kết thúc',
		'AET' => 'Sau hiệp phụ',
		'PEN' => 'Sau luân lưu',
		'PST' => 'Hoãn',
		'CANC' => 'Huỷ',
		'ABD' => 'Bỏ dở',
		'SUSP' => 'Tạm dừng',
		'INT' => 'Gián đoạn',
		'BT' => 'Nghỉ',
		'P' => 'Luân lưu',
		'AWD' => 'Xử thắng',
		'WO' => 'Xử thắng',
		'TBD' => 'Chưa xác định',
	];
	if ( ckst_is_live( $m ) && ! in_array( $m['code'], [ 'HT', 'SUSP', 'INT', 'BT', 'P' ], true ) ) {
		return ckst_minute( $m );
	}
	return $map[ $m['code'] ] ?? $m['time'];
}

function ckst_status_badge( $m, $short = false ) {
	if ( ckst_is_live( $m ) ) {
		return '<span class="ckst-st ckst-st-live" data-st><i class="ckst-dot"></i><b>'
			. esc_html( ckst_status_text( $m, $short ) ) . '</b></span>';
	}
	if ( ckst_is_done( $m ) ) {
		return '<span class="ckst-st ckst-st-ft" data-st>' . esc_html( ckst_status_text( $m, $short ) ) . '</span>';
	}
	if ( ckst_is_off( $m ) ) {
		return '<span class="ckst-st ckst-st-off" data-st>' . esc_html( ckst_status_text( $m, $short ) ) . '</span>';
	}
	return '<span class="ckst-st ckst-st-ns" data-st>' . esc_html( $m['time'] ) . '</span>';
}

function ckst_has_score( $m ) {
	return '' !== $m['gh'] && null !== $m['gh'];
}

function ckst_state( $m ) {
	return ckst_is_live( $m ) ? 'live' : ( ckst_is_done( $m ) ? 'ft' : ( ckst_is_off( $m ) ? 'off' : 'ns' ) );
}

function ckst_match_json( $m ) {
	return wp_json_encode( ckst_match_arr( $m ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG );
}

function ckst_match_arr( $m ) {
	return [
		'id' => $m['id'],
		'ts' => $m['ts'],
		'time' => $m['time'],
		'date' => $m['date'],
		'code' => $m['code'],
		'el' => $m['el'],
		'ex' => $m['ex'],
		'gh' => $m['gh'],
		'ga' => $m['ga'],
		'league' => $m['league']['name'],
		'llogo' => $m['league']['logo'],
		'round' => ckst_round_vi( $m['round'] ),
		'home' => $m['home'],
		'away' => $m['away'],
		'url' => ckst_url_match( $m ),
		'venue' => $m['venue'],
		'eid' => $m['eid'] ?? '',
		'sport' => $m['sport'] ?? '',
		'streams' => array_values( ckst_streams_for( $m ) ),
	];
}

function ckst_updated( $text ) {
	$time = date_create( $text );
	return $time ? $time->format( 'H:i d/m/Y' ) : $text;
}

function ckst_match_row( $m ) {
	$state = ckst_state( $m );
	$sc = ckst_has_score( $m );
	ob_start();
	?>
	<a class="ckst-mrow ckst-is-<?php echo esc_attr( $state ); ?><?php echo ckst_streams_for( $m ) ? ' ckst-has-tv' : ''; ?>" href="<?php echo esc_url( ckst_url_match( $m ) ); ?>" data-mid="<?php echo (int) $m['id']; ?>" data-search="<?php echo esc_attr( strtolower( remove_accents( $m['home']['name'] . ' ' . $m['away']['name'] . ' ' . $m['league']['name'] ) ) ); ?>">
		<span class="ckst-mrow-time"><?php echo ckst_status_badge( $m, true ); ?></span>
		<span class="ckst-mrow-team ckst-h">
			<span class="ckst-nm"><?php echo esc_html( $m['home']['name'] ); ?></span>
			<?php echo ckst_img( $m['home']['logo'], $m['home']['name'], 'ckst-tl', 26 ); ?>
		</span>
		<span class="ckst-mrow-score">
			<b data-sh><?php echo $sc ? esc_html( $m['gh'] ) : ''; ?></b><i><?php echo $sc ? '-' : 'VS'; ?></i><b data-sa><?php echo $sc ? esc_html( $m['ga'] ) : ''; ?></b>
		</span>
		<span class="ckst-mrow-team ckst-a">
			<?php echo ckst_img( $m['away']['logo'], $m['away']['name'], 'ckst-tl', 26 ); ?>
			<span class="ckst-nm"><?php echo esc_html( $m['away']['name'] ); ?></span>
		</span>
		<span class="ckst-mrow-cta"><?php echo 'ft' === $state || ckst_is_off( $m ) ? '<span class="ckst-btn-mini ckst-ghost">Chi tiết</span>' : ( 'live' === $state ? '<span class="ckst-btn-mini ckst-live"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>Xem</span>' : '<span class="ckst-btn-mini">Xem</span>' ); ?></span>
	</a>
	<?php
	return ob_get_clean();
}

function ckst_league_group( $g, $open = true ) {
	$l = $g['league'];
	ob_start();
	?>
	<section class="ckst-lgroup" data-lgroup>
		<header class="ckst-lgroup-h">
			<a href="<?php echo esc_url( ckst_url_league( $l ) ); ?>" class="ckst-lgroup-name">
				<?php echo ckst_img( $l['logo'], $l['name'], 'ckst-ll', 22, 'league' ); ?>
				<span><b><?php echo esc_html( $l['name'] ); ?></b><?php if ( $l['country'] ) : ?><small><?php echo esc_html( $l['country'] ); ?></small><?php endif; ?></span>
			</a>
			<span class="ckst-lgroup-count"><?php echo count( $g['matches'] ); ?> trận</span>
		</header>
		<div class="ckst-lgroup-b">
			<?php
			foreach ( $g['matches'] as $m ) {
				echo ckst_match_row( $m );
			}
			?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

function ckst_groups_html( $list, $empty = 'Chưa có trận đấu.' ) {
	if ( ! $list ) {
		return '<div class="ckst-empty"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M8 15s1.5-2 4-2 4 2 4 2M9 9h.01M15 9h.01"/></svg><p>'
			. esc_html( $empty ) . '</p></div>';
	}
	$html = '';
	foreach ( ckst_group_by_league( $list ) as $g ) {
		$html .= ckst_league_group( $g );
	}
	return $html;
}

function ckst_live_tile( $m, $i = 0 ) {
	$sc = ckst_has_score( $m );
	ob_start();
	?>
	<?php $blv = ckst_streams_for( $m ); ?>
	<a class="ckst-tile ckst-is-<?php echo esc_attr( ckst_state( $m ) ); ?>" href="<?php echo esc_url( ckst_url_match( $m ) ); ?>" data-mid="<?php echo (int) $m['id']; ?>" data-eid="<?php echo esc_attr( $m['eid'] ?? '' ); ?>" style="--h:<?php echo (int) ( ( $m['home']['id'] * 47 ) % 360 ); ?>;--a:<?php echo (int) ( ( $m['away']['id'] * 47 ) % 360 ); ?>">
		<div class="ckst-tile-thumb">
			<div class="ckst-tile-pitch"></div>
			<div class="ckst-tile-top">
				<?php echo ckst_status_badge( $m, true ); ?>
				<span class="ckst-tile-lg"><?php echo esc_html( $m['league']['name'] ); ?></span>
			</div>
			<div class="ckst-tile-vs">
				<?php echo ckst_img( $m['home']['logo'], $m['home']['name'], 'ckst-tlogo', 52 ); ?>
				<div class="ckst-tile-score"><b data-sh><?php echo $sc ? esc_html( $m['gh'] ) : ''; ?></b><i><?php echo $sc ? ':' : 'VS'; ?></i><b data-sa><?php echo $sc ? esc_html( $m['ga'] ) : ''; ?></b></div>
				<?php echo ckst_img( $m['away']['logo'], $m['away']['name'], 'ckst-tlogo', 52 ); ?>
			</div>
			<span class="ckst-tile-play"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></span>
			<?php if ( $blv ) : ?><span class="ckst-tile-blv"><svg viewBox="0 0 24 24"><rect x="9" y="2" width="6" height="12" rx="3"/><path d="M5 10a7 7 0 0 0 14 0M12 17v4"/></svg><?php echo esc_html( preg_replace( '/ · (HD|SD)$/', '', $blv[0]['label'] ) ); ?></span><?php endif; ?>
			<?php if ( ( $m['ty'] ?? 1 ) !== 1 ) : ?><span class="ckst-tile-sport"><?php echo esc_html( $m['sport'] ); ?></span><?php endif; ?>
		</div>
		<div class="ckst-tile-meta">
			<b><?php echo esc_html( $m['home']['name'] ); ?> <em>vs</em> <?php echo esc_html( $m['away']['name'] ); ?></b>
			<small><?php echo esc_html( ckst_round_vi( $m['round'] ) ?: $m['league']['country'] ); ?><?php echo $m['venue'] ? ' · ' . esc_html( $m['venue'] ) : ''; ?></small>
		</div>
	</a>
	<?php
	return ob_get_clean();
}

function ckst_hot_card( $m ) {
	$sc = ckst_has_score( $m );
	ob_start();
	?>
	<a class="ckst-hcard ckst-is-<?php echo esc_attr( ckst_state( $m ) ); ?>" href="<?php echo esc_url( ckst_url_match( $m ) ); ?>" data-mid="<?php echo (int) $m['id']; ?>">
		<div class="ckst-hcard-lg"><?php echo ckst_img( $m['league']['logo'], $m['league']['name'], 'ckst-ll', 18, 'league' ); ?><span><?php echo esc_html( $m['league']['name'] ); ?></span></div>
		<div class="ckst-hcard-body">
			<div class="ckst-hcard-team"><?php echo ckst_img( $m['home']['logo'], $m['home']['name'], 'ckst-tlogo', 56 ); ?><b><?php echo esc_html( $m['home']['name'] ); ?></b></div>
			<div class="ckst-hcard-mid">
				<?php if ( $sc ) : ?>
					<div class="ckst-hcard-score"><b data-sh><?php echo esc_html( $m['gh'] ); ?></b><i>-</i><b data-sa><?php echo esc_html( $m['ga'] ); ?></b></div>
				<?php else : ?>
					<div class="ckst-hcard-time"><?php echo esc_html( $m['time'] ); ?></div>
				<?php endif; ?>
				<?php echo ckst_status_badge( $m ); ?>
				<small><?php echo esc_html( ckst_date_label( $m['date'] ) ); ?></small>
			</div>
			<div class="ckst-hcard-team"><?php echo ckst_img( $m['away']['logo'], $m['away']['name'], 'ckst-tlogo', 56 ); ?><b><?php echo esc_html( $m['away']['name'] ); ?></b></div>
		</div>
		<div class="ckst-hcard-foot"><span class="ckst-btn-mini <?php echo ckst_is_live( $m ) ? 'ckst-live' : ''; ?>"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg><?php echo ckst_is_live( $m ) ? 'Xem trực tiếp' : 'Vào phòng live'; ?></span></div>
	</a>
	<?php
	return ob_get_clean();
}

function ckst_player( $m, $big = true ) {
	$sc = ckst_has_score( $m );
	ob_start();
	?>
	<div class="ckst-player <?php echo $big ? 'ckst-player-big ' : ''; ?>ckst-is-<?php echo esc_attr( ckst_state( $m ) ); ?>" data-player data-mid="<?php echo (int) $m['id']; ?>" data-eid="<?php echo esc_attr( $m['eid'] ?? '' ); ?>" data-ty="<?php echo (int) ( $m['ty'] ?? 1 ); ?>">
		<script type="application/json" data-match><?php echo ckst_match_json( $m ); ?></script>
		<div class="ckst-player-stage">
			<div class="ckst-player-vbox">
			<video class="ckst-player-video" playsinline muted controls controlslist="nofullscreen nodownload noremoteplayback" disablepictureinpicture hidden></video>
			<div class="ckst-player-cover ckst-pos-<?php echo esc_attr( isset( CKST_COVER_PLACES[ get_theme_mod( 'ckst_cover_pos', 'tr' ) ] ) ? get_theme_mod( 'ckst_cover_pos', 'tr' ) : 'tr' ); ?>" aria-hidden="true">
				<span class="ckst-pc-pill"><img src="<?php echo esc_url( CKST_URI . '/assets/img/logo@2x.webp' ); ?>" alt="<?php echo esc_attr( ckst_brand() ); ?>" width="1104" height="240" loading="lazy"></span>
				<span class="ckst-pc-live"><i></i>LIVE</span>
			</div>
			</div>
			<iframe class="ckst-player-frame" hidden allow="autoplay; encrypted-media; fullscreen; picture-in-picture" referrerpolicy="no-referrer"></iframe>
			<div class="ckst-player-scene" data-scene>
				<div class="ckst-scene-bg"><div class="ckst-scene-pitch"><i class="ckst-pl-c"></i><i class="ckst-pl-l"></i><i class="ckst-pl-bl"></i><i class="ckst-pl-br"></i><span class="ckst-ball"></span></div></div>
				<div class="ckst-scene-top">
					<span class="ckst-scene-lg"><?php echo ckst_img( $m['league']['logo'], $m['league']['name'], 'ckst-ll', 20, 'league' ); ?><?php echo esc_html( $m['league']['name'] ); ?></span>
					<?php echo ckst_status_badge( $m ); ?>
				</div>
				<div class="ckst-scene-board">
					<div class="ckst-scene-team"><?php echo ckst_img( $m['home']['logo'], $m['home']['name'], 'ckst-tlogo', 96 ); ?><b data-hn><?php echo esc_html( $m['home']['name'] ); ?></b></div>
					<div class="ckst-scene-mid">
						<div class="ckst-scene-score" <?php echo $sc ? '' : 'hidden'; ?>><b data-sh><?php echo esc_html( $m['gh'] ); ?></b><i>:</i><b data-sa><?php echo esc_html( $m['ga'] ); ?></b></div>
						<div class="ckst-scene-count" data-count <?php echo $sc ? 'hidden' : ''; ?>><?php echo esc_html( $m['time'] ); ?></div>
						<button type="button" class="ckst-scene-msg" data-msg data-retry>Đang kết nối tín hiệu…</button>
					</div>
					<div class="ckst-scene-team"><?php echo ckst_img( $m['away']['logo'], $m['away']['name'], 'ckst-tlogo', 96 ); ?><b data-an><?php echo esc_html( $m['away']['name'] ); ?></b></div>
				</div>
			</div>
			<div class="ckst-player-wm"><?php echo ckst_logo_svg( 'wm' ); ?></div>
			<button type="button" class="ckst-player-unmute" data-unmute hidden><svg viewBox="0 0 24 24"><path d="M11 5 6 9H2v6h4l5 4zM23 9l-6 6M17 9l6 6"/></svg>Bấm để bật tiếng</button>
		</div>
		<div class="ckst-player-bar">
			<div class="ckst-servers" data-servers><span class="ckst-servers-l">Nguồn phát:</span><button type="button" class="ckst-srv ckst-on" disabled>Đang dò…</button></div>
			<div class="ckst-player-tools">
				<button type="button" class="ckst-tool" data-fs title="Toàn màn hình"><svg viewBox="0 0 24 24"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg><span>Toàn màn hình</span></button>
				<button type="button" class="ckst-tool" data-theater title="Chế độ rạp"><svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/></svg><span>Rạp</span></button>
				<button type="button" class="ckst-tool" data-share title="Chia sẻ"><svg viewBox="0 0 24 24"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.6 13.5 6.8 4M15.4 6.5l-6.8 4"/></svg><span>Chia sẻ</span></button>
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

function ckst_zone( $desc ) {
	$desc = strtolower( (string) $desc );
	if ( '' === $desc ) {
		return '';
	}
	$rules = [
		'/relegation(?!.*group)|xuống hạng/' => 'ckst-z4',
		'/champions league/' => 'ckst-z1',
		'/europa league/' => 'ckst-z2',
		'/conference/' => 'ckst-z3',
		'/play-?off|qualif|knockout|round of 32/' => 'ckst-z2',
		'/promotion|championship (group|round)|final ?series|next round|1\/8|round of 16|title/' => 'ckst-z1',
	];
	foreach ( $rules as $re => $z ) {
		if ( preg_match( $re, $desc ) ) {
			return $z;
		}
	}
	return 'ckst-z5';
}

function ckst_desc_vi( $d ) {
	$r = [
		'/^Promotion - /i' => 'Vào ',
		'/^Relegation - /i' => 'Xuống ',
		'/Relegation/i' => 'Xuống hạng',
		'/Promotion/i' => 'Lên hạng',
		'/\(Championship Group\)/i' => '(Nhóm tranh vô địch)',
		'/\(Relegation Group\)/i' => '(Nhóm trụ hạng)',
		'/\(Group Stage(: [^)]*)?\)/i' => '(vòng bảng)',
		'/\(League phase(: [^)]*)?\)/i' => '(vòng phân hạng)',
		'/\(Qualification(: [^)]*)?\)/i' => '(vòng loại)',
		'/\(Play Offs?(: [^)]*)?\)/i' => '(play-off)',
		'/Champions League/i' => 'Cúp C1',
		'/Europa League/i' => 'Cúp C2',
		'/Conference League/i' => 'Cúp C3',
		'/Next Round/i' => 'Đi tiếp',
	];
	return trim( preg_replace( array_keys( $r ), array_values( $r ), (string) $d ) );
}

function ckst_form_html( $form, $limit = 5 ) {
	$out = '';
	foreach ( array_slice( str_split( strtoupper( (string) $form ) ), 0, $limit ) as $f ) {
		if ( $f && isset( [ 'W' => 1, 'D' => 1, 'L' => 1 ][ $f ] ) ) {
			$out .= '<i class="ckst-f-' . esc_attr( strtolower( $f ) ) . '">'
				. esc_html( [ 'W' => 'T', 'D' => 'H', 'L' => 'B' ][ $f ] ) . '</i>';
		}
	}
	return $out;
}

function ckst_standings_table( $st, $highlight = [], $limit = 0, $league = null ) {
	if ( ! $st || empty( $st['groups'] ) ) {
		return '<div class="ckst-empty"><p>Chưa có bảng xếp hạng cho giải này.</p></div>';
	}
	$groups = $st['groups'];
	$multi = count( $groups ) > 1;
	$tabbed = $multi && ! $limit;
	$open = array_key_first( $groups );
	if ( $highlight ) {
		$best = -1;
		foreach ( $groups as $g => $rows ) {
			foreach ( $rows as $r ) {
				if ( in_array( (int) $r['tid'], $highlight, true ) && (int) $r['pl'] > $best ) {
					$best = (int) $r['pl'];
					$open = $g;
				}
			}
		}
	}
	$descs = [];
	ob_start();
	if ( $tabbed ) {
		echo '<div data-tabs><div class="ckst-tabs ckst-sub" role="tablist">';
		$i = 0;
		foreach ( $groups as $g => $rows ) {
			echo '<button type="button" data-tab="g' . $i . '" class="' . ( $g === $open ? 'ckst-on' : '' ) . '">'
				. esc_html( trim( $g ) ) . ' <span>' . count( $rows ) . '</span></button>';
			$i++;
		}
		echo '</div>';
	}
	$i = 0;
	if ( $limit && $multi ) {
		$groups = [ $open => $groups[ $open ] ];
	}
	foreach ( $groups as $gname => $rows ) :
		$rows = $limit ? array_slice( $rows, 0, $limit ) : $rows;
		?>
		<div class="ckst-stable" <?php echo $tabbed ? 'data-pane="g' . $i . '"' . ( $gname === $open ? '' : ' hidden' ) : ''; ?>>
			<?php if ( $multi && ! $tabbed ) : ?><h4 class="ckst-stable-g"><?php echo esc_html( trim( $gname ) ); ?></h4><?php endif; ?>
			<table>
				<thead><tr><th class="ckst-c-rk">#</th><th class="ckst-c-tm">Đội</th><th>Tr</th><?php if ( ! $limit ) : ?><th class="ckst-xs">T</th><th class="ckst-xs">H</th><th class="ckst-xs">B</th><th class="ckst-sm">BT</th><?php endif; ?><th>HS</th><th class="ckst-c-pts">Đ</th><?php if ( ! $limit ) : ?><th class="ckst-sm">TB</th><th class="ckst-sm ckst-c-form">Phong độ</th><?php endif; ?></tr></thead>
				<tbody>
				<?php
				foreach ( $rows as $r ) :
					$zone = ckst_zone( $r['desc'] );
					if ( $zone && ! $limit ) {
						$descs[ $r['desc'] ] = $zone;
					}
					$mv = 'up' === $r['st']
						? '<em class="ckst-mv ckst-up" title="Tăng hạng">▲</em>'
						: ( 'down' === $r['st'] ? '<em class="ckst-mv ckst-dn" title="Giảm hạng">▼</em>' : '' );
					?>
					<tr class="<?php echo esc_attr( $zone . ( in_array( (int) $r['tid'], $highlight, true ) ? ' ckst-hl' : '' ) ); ?>" title="<?php echo esc_attr( ckst_desc_vi( $r['desc'] ) ); ?>">
						<td class="ckst-c-rk"><span><?php echo (int) $r['rk']; ?></span><?php echo $limit ? '' : $mv; ?></td>
						<td class="ckst-c-tm"><?php echo ckst_img( $r['team']['logo'], $r['team']['name'], 'ckst-tl', 20 ); ?><b><?php echo esc_html( $r['team']['name'] ); ?></b></td>
						<td><?php echo (int) $r['pl']; ?></td>
						<?php if ( ! $limit ) : ?>
						<td class="ckst-xs"><?php echo (int) $r['w']; ?></td>
						<td class="ckst-xs"><?php echo (int) $r['d']; ?></td>
						<td class="ckst-xs"><?php echo (int) $r['l']; ?></td>
						<td class="ckst-sm"><?php echo (int) $r['gf'] . ':' . (int) $r['ga']; ?></td>
						<?php endif; ?>
						<td><?php echo ( $r['gd'] > 0 ? '+' : '' ) . (int) $r['gd']; ?></td>
						<td class="ckst-c-pts"><b><?php echo (int) $r['pts']; ?></b></td>
						<?php if ( ! $limit ) : ?>
						<td class="ckst-sm"><?php echo esc_html( $r['pl'] ? number_format( $r['pts'] / $r['pl'], 2, ',', '' ) : '0' ); ?></td>
						<td class="ckst-sm ckst-c-form"><?php echo ckst_form_html( $r['form'] ); ?></td>
						<?php endif; ?>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<?php
		$i++;
	endforeach;
	if ( $tabbed ) {
		echo '</div>';
	}
	if ( ! $limit && $descs ) :
		?>
		<div class="ckst-legend"><?php foreach ( $descs as $d => $z ) : ?><span><i class="<?php echo esc_attr( $z ); ?>"></i><?php echo esc_html( ckst_desc_vi( $d ) ); ?></span><?php endforeach; ?><span class="ckst-legend-n">Phong độ: trận mới nhất bên trái · TB = điểm trung bình/trận</span></div>
	<?php
	endif;
	return ob_get_clean();
}

function ckst_logo_svg( $variant = '' ) {
	$i = CKST_URI . '/assets/img/';
	if ( has_custom_logo() ) {
		return wp_get_attachment_image( (int) get_theme_mod( 'custom_logo' ), 'full', false, [
			'class' => 'ckst-logo-img',
			'alt' => ckst_brand(),
			'loading' => 'eager',
		] );
	}
	if ( 'wm' === $variant ) {
		return '<img class="ckst-logo-mark" src="' . esc_url( $i . 'logo@2x.webp' )
			. '" alt="' . esc_attr( ckst_brand() ) . '" width="1104" height="240" loading="lazy">';
	}

	return '<img class="ckst-logo-img' . ( $variant ? ' ckst-' . esc_attr( $variant ) : '' ) . '" src="'
		. esc_url( $i . 'logo.webp' ) . '" srcset="' . esc_url( $i . 'logo.webp' ) . ' 1x, '
		. esc_url( $i . 'logo@2x.webp' ) . ' 2x" alt="' . esc_attr( ckst_brand() )
		. '" width="202" height="44" fetchpriority="high">';
}

function ckst_breadcrumb( $items ) {
	$all = array_merge( [ [ 'Trang chủ', home_url( '/' ) ] ], $items );
	$ld = [];
	$html = '<nav class="ckst-crumb" aria-label="breadcrumb">';
	foreach ( $all as $i => $it ) {
		$ld[] = [ '@type' => 'ListItem', 'position' => $i + 1, 'name' => $it[0], 'item' => $it[1] ?? '' ];
		$html .= ( $i ? '<span class="ckst-sep">/</span>' : '' )
			. (
				! empty( $it[1] ) && $i < count( $all ) - 1
					? '<a href="' . esc_url( $it[1] ) . '">' . esc_html( $it[0] ) . '</a>'
					: '<span>' . esc_html( $it[0] ) . '</span>'
			);
	}
	ckst_ld( [ '@type' => 'BreadcrumbList', 'itemListElement' => $ld ] );
	return $html . '</nav>';
}

function ckst_section_head( $title, $sub = '', $link = '', $link_text = 'Xem tất cả', $icon = '' ) {
	return '<div class="ckst-shead"><div><h2>' . $icon . esc_html( $title ) . '</h2>'
		. ( $sub ? '<p>' . esc_html( $sub ) . '</p>' : '' ) . '</div>'
		. (
			$link
				? '<a class="ckst-shead-more" href="' . esc_url( $link ) . '">' . esc_html( $link_text )
					. ' <svg viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></svg></a>'
				: ''
		) . '</div>';
}

function ckst_day_block( $date, $type ) {
	$list = 'results' === $type
		? ckst_matches_on( $date, function ( $m ) { return ckst_is_done( $m ) || ckst_is_off( $m ); } )
		: ckst_matches_on( $date );
	$label = mb_strtolower( ckst_date_label( $date, true ) );
	$title = ( 'results' === $type ? 'Kết quả ' : 'Lịch thi đấu ' ) . $label;
	$empty = 'results' === $type ? 'Chưa có trận nào kết thúc trong ngày này.' : 'Không có trận đấu nào trong ngày này.';
	$html = '<div class="ckst-mc-h"><h2 class="ckst-mc-title">' . esc_html( $title )
		. '</h2><label class="ckst-filter"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg><input type="search" placeholder="Lọc đội / giải…" data-filter></label></div>'
		. '<div class="ckst-mc-b">' . ckst_groups_html( $list, $empty ) . '</div>';
	return [ 'html' => $html, 'count' => count( $list ), 'label' => $label ];
}

function ckst_day_count( $date, $type ) {
	if ( 'results' !== $type ) {
		return count( ckst_fx_index( $date ) );
	}
	return count( ckst_matches_on( $date, function ( $m ) { return ckst_is_done( $m ) || ckst_is_off( $m ); } ) );
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'ckst/v1', '/day', [
		'methods' => 'GET',
		'permission_callback' => '__return_true',
		'args' => [
			'date' => [
				'required' => true,
				'validate_callback' => function ( $v ) { return (bool) preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v ); }
			],
			'type' => [ 'default' => 'schedule', 'enum' => [ 'schedule', 'results' ] ],
		],
		'callback' => function ( WP_REST_Request $r ) {
			ckst_prefetch( [
				ckst_fx_path( $r['date'] ),
				'live.json',
				'leagues.json',
				'hot.json',
				'video/livestream.json',
				'video/all.json'
			] );
			$res = rest_ensure_response( ckst_day_block( $r['date'], $r['type'] ) );
			$res->header( 'Cache-Control', 'public, max-age=60' );
			return $res;
		},
	] );
} );
