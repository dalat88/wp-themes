<?php
defined( 'ABSPATH' ) || exit;

function ckkq_slug( $s ) {
	return sanitize_title( remove_accents( $s ) );
}

function ckkq_url_match( $m ) {
	$code = ! empty( $m['id'] ) ? $m['id'] : ( $m['eid'] ?? '' );
	$l    = $m['league'] ?? [];
	$slug = trim(
		ckkq_slug( isset( CKKQ_VIET_LEAGUES[ $l['id'] ?? 0 ] ) ? $l['name_en'] : ( $l['name'] ?? '' ) ) . '-' . ckkq_slug( $m['home']['name'] . ' vs ' . $m['away']['name'] ),
		'-'
	);
	return home_url( 'truc-tiep-bong-da/' . $slug . '-' . $code . '/' );
}

function ckkq_url_league( $l ) {
	return home_url( 'giai-dau/' . ckkq_slug( $l['name_en'] ?? $l['name'] ) . '-' . $l['id'] . '/' );
}

function ckkq_url_standings( $l ) {
	return home_url( 'bang-xep-hang/' . ckkq_slug( $l['name_en'] ?? $l['name'] ) . '-' . $l['id'] . '/' );
}

function ckkq_img( $src, $alt, $class = '', $size = 40, $kind = 'team' ) {
	$ph = 'team' === $kind ? 'data-fb="team"' : 'data-fb="league"';
	if ( ! $src ) {
		return '<span class="ckkq-ph ckkq-ph-' . esc_attr( $kind ) . ' ckkq-size-' . (int) $size . ' ' . esc_attr( $class )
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

function ckkq_round_vi( $r ) {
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

function ckkq_weekday( $date ) {
	$w = [ 'CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7' ];
	return $w[ (int) wp_date( 'w', strtotime( $date . ' 12:00:00' ) ) ];
}

function ckkq_date_label( $date, $long = false ) {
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
	return ckkq_weekday( $date ) . ', ' . $dm;
}

function ckkq_minute( $m ) {
	if ( 'HT' === $m['code'] ) {
		return 'HT';
	}
	if ( '' === $m['el'] || null === $m['el'] ) {
		return 'LIVE';
	}
	return $m['el'] . ( $m['ex'] ? '+' . $m['ex'] : '' ) . "'";
}

function ckkq_status_text( $m, $short = false ) {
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
	if ( ckkq_is_live( $m ) && ! in_array( $m['code'], [ 'HT', 'SUSP', 'INT', 'BT', 'P' ], true ) ) {
		return ckkq_minute( $m );
	}
	return $map[ $m['code'] ] ?? $m['time'];
}

function ckkq_status_badge( $m, $short = false ) {
	if ( ckkq_is_live( $m ) ) {
		return '<span class="ckkq-st ckkq-st-live" data-st><i class="ckkq-dot"></i><b>'
			. esc_html( ckkq_status_text( $m, $short ) ) . '</b></span>';
	}
	if ( ckkq_is_done( $m ) ) {
		return '<span class="ckkq-st ckkq-st-ft" data-st>' . esc_html( ckkq_status_text( $m, $short ) ) . '</span>';
	}
	if ( ckkq_is_off( $m ) ) {
		return '<span class="ckkq-st ckkq-st-off" data-st>' . esc_html( ckkq_status_text( $m, $short ) ) . '</span>';
	}
	return '<span class="ckkq-st ckkq-st-ns" data-st>' . esc_html( $m['time'] ) . '</span>';
}

function ckkq_has_score( $m ) {
	return '' !== $m['gh'] && null !== $m['gh'];
}

function ckkq_state( $m ) {
	return ckkq_is_live( $m ) ? 'live' : ( ckkq_is_done( $m ) ? 'ft' : ( ckkq_is_off( $m ) ? 'off' : 'ns' ) );
}

function ckkq_match_json( $m ) {
	return wp_json_encode( ckkq_match_arr( $m ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG );
}

function ckkq_match_arr( $m ) {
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
		'round' => ckkq_round_vi( $m['round'] ),
		'home' => $m['home'],
		'away' => $m['away'],
		'url' => ckkq_url_match( $m ),
		'venue' => $m['venue'],
		'eid' => $m['eid'] ?? '',
		'sport' => $m['sport'] ?? '',
		'streams' => array_values( ckkq_streams_for( $m ) ),
	];
}

function ckkq_updated( $text ) {
	$time = date_create( $text );
	return $time ? $time->format( 'H:i d/m/Y' ) : $text;
}

function ckkq_match_row( $m ) {
	$state = ckkq_state( $m );
	$sc = ckkq_has_score( $m );
	ob_start();
	?>
	<a class="ckkq-mrow ckkq-is-<?php echo esc_attr( $state ); ?><?php echo ckkq_streams_for( $m ) ? ' ckkq-has-tv' : ''; ?>" href="<?php echo esc_url( ckkq_url_match( $m ) ); ?>" data-mid="<?php echo (int) $m['id']; ?>" data-search="<?php echo esc_attr( strtolower( remove_accents( $m['home']['name'] . ' ' . $m['away']['name'] . ' ' . $m['league']['name'] ) ) ); ?>">
		<span class="ckkq-mrow-time"><?php echo ckkq_status_badge( $m, true ); ?></span>
		<span class="ckkq-mrow-team ckkq-h">
			<span class="ckkq-nm"><?php echo esc_html( $m['home']['name'] ); ?></span>
			<?php echo ckkq_img( $m['home']['logo'], $m['home']['name'], 'ckkq-tl', 26 ); ?>
		</span>
		<span class="ckkq-mrow-score">
			<b data-sh><?php echo $sc ? esc_html( $m['gh'] ) : ''; ?></b><i><?php echo $sc ? '-' : 'VS'; ?></i><b data-sa><?php echo $sc ? esc_html( $m['ga'] ) : ''; ?></b>
		</span>
		<span class="ckkq-mrow-team ckkq-a">
			<?php echo ckkq_img( $m['away']['logo'], $m['away']['name'], 'ckkq-tl', 26 ); ?>
			<span class="ckkq-nm"><?php echo esc_html( $m['away']['name'] ); ?></span>
		</span>
		<span class="ckkq-mrow-cta"><?php echo 'ft' === $state || ckkq_is_off( $m ) ? '<span class="ckkq-btn-mini ckkq-ghost">Chi tiết</span>' : ( 'live' === $state ? '<span class="ckkq-btn-mini ckkq-live"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>Xem</span>' : '<span class="ckkq-btn-mini">Xem</span>' ); ?></span>
	</a>
	<?php
	return ob_get_clean();
}

function ckkq_league_group( $g, $open = true ) {
	$l = $g['league'];
	ob_start();
	?>
	<section class="ckkq-lgroup" data-lgroup>
		<header class="ckkq-lgroup-h">
			<a href="<?php echo esc_url( ckkq_url_league( $l ) ); ?>" class="ckkq-lgroup-name">
				<?php echo ckkq_img( $l['logo'], $l['name'], 'ckkq-ll', 22, 'league' ); ?>
				<span><b><?php echo esc_html( $l['name'] ); ?></b><?php if ( $l['country'] ) : ?><small><?php echo esc_html( $l['country'] ); ?></small><?php endif; ?></span>
			</a>
			<span class="ckkq-lgroup-count"><?php echo count( $g['matches'] ); ?> trận</span>
		</header>
		<div class="ckkq-lgroup-b">
			<?php
			foreach ( $g['matches'] as $m ) {
				echo ckkq_match_row( $m );
			}
			?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

function ckkq_groups_html( $list, $empty = 'Chưa có trận đấu.' ) {
	if ( ! $list ) {
		return '<div class="ckkq-empty"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M8 15s1.5-2 4-2 4 2 4 2M9 9h.01M15 9h.01"/></svg><p>'
			. esc_html( $empty ) . '</p></div>';
	}
	$html = '';
	foreach ( ckkq_group_by_league( $list ) as $g ) {
		$html .= ckkq_league_group( $g );
	}
	return $html;
}

function ckkq_live_tile( $m, $i = 0 ) {
	$sc = ckkq_has_score( $m );
	ob_start();
	?>
	<?php $blv = ckkq_streams_for( $m ); ?>
	<a class="ckkq-tile ckkq-is-<?php echo esc_attr( ckkq_state( $m ) ); ?>" href="<?php echo esc_url( ckkq_url_match( $m ) ); ?>" data-mid="<?php echo (int) $m['id']; ?>" data-eid="<?php echo esc_attr( $m['eid'] ?? '' ); ?>" style="--h:<?php echo (int) ( ( $m['home']['id'] * 47 ) % 360 ); ?>;--a:<?php echo (int) ( ( $m['away']['id'] * 47 ) % 360 ); ?>">
		<div class="ckkq-tile-thumb">
			<div class="ckkq-tile-pitch"></div>
			<div class="ckkq-tile-top">
				<?php echo ckkq_status_badge( $m, true ); ?>
				<span class="ckkq-tile-lg"><?php echo esc_html( $m['league']['name'] ); ?></span>
			</div>
			<div class="ckkq-tile-vs">
				<?php echo ckkq_img( $m['home']['logo'], $m['home']['name'], 'ckkq-tlogo', 52 ); ?>
				<div class="ckkq-tile-score"><b data-sh><?php echo $sc ? esc_html( $m['gh'] ) : ''; ?></b><i><?php echo $sc ? ':' : 'VS'; ?></i><b data-sa><?php echo $sc ? esc_html( $m['ga'] ) : ''; ?></b></div>
				<?php echo ckkq_img( $m['away']['logo'], $m['away']['name'], 'ckkq-tlogo', 52 ); ?>
			</div>
			<span class="ckkq-tile-play"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></span>
			<?php if ( $blv ) : ?><span class="ckkq-tile-blv"><svg viewBox="0 0 24 24"><rect x="9" y="2" width="6" height="12" rx="3"/><path d="M5 10a7 7 0 0 0 14 0M12 17v4"/></svg><?php echo esc_html( preg_replace( '/ · (HD|SD)$/', '', $blv[0]['label'] ) ); ?></span><?php endif; ?>
			<?php if ( ( $m['ty'] ?? 1 ) !== 1 ) : ?><span class="ckkq-tile-sport"><?php echo esc_html( $m['sport'] ); ?></span><?php endif; ?>
		</div>
		<div class="ckkq-tile-meta">
			<b><?php echo esc_html( $m['home']['name'] ); ?> <em>vs</em> <?php echo esc_html( $m['away']['name'] ); ?></b>
			<small><?php echo esc_html( ckkq_round_vi( $m['round'] ) ?: $m['league']['country'] ); ?><?php echo $m['venue'] ? ' · ' . esc_html( $m['venue'] ) : ''; ?></small>
		</div>
	</a>
	<?php
	return ob_get_clean();
}

function ckkq_hot_card( $m ) {
	$sc = ckkq_has_score( $m );
	ob_start();
	?>
	<a class="ckkq-hcard ckkq-is-<?php echo esc_attr( ckkq_state( $m ) ); ?>" href="<?php echo esc_url( ckkq_url_match( $m ) ); ?>" data-mid="<?php echo (int) $m['id']; ?>">
		<div class="ckkq-hcard-lg"><?php echo ckkq_img( $m['league']['logo'], $m['league']['name'], 'ckkq-ll', 18, 'league' ); ?><span><?php echo esc_html( $m['league']['name'] ); ?></span></div>
		<div class="ckkq-hcard-body">
			<div class="ckkq-hcard-team"><?php echo ckkq_img( $m['home']['logo'], $m['home']['name'], 'ckkq-tlogo', 56 ); ?><b><?php echo esc_html( $m['home']['name'] ); ?></b></div>
			<div class="ckkq-hcard-mid">
				<?php if ( $sc ) : ?>
					<div class="ckkq-hcard-score"><b data-sh><?php echo esc_html( $m['gh'] ); ?></b><i>-</i><b data-sa><?php echo esc_html( $m['ga'] ); ?></b></div>
				<?php else : ?>
					<div class="ckkq-hcard-time"><?php echo esc_html( $m['time'] ); ?></div>
				<?php endif; ?>
				<?php echo ckkq_status_badge( $m ); ?>
				<small><?php echo esc_html( ckkq_date_label( $m['date'] ) ); ?></small>
			</div>
			<div class="ckkq-hcard-team"><?php echo ckkq_img( $m['away']['logo'], $m['away']['name'], 'ckkq-tlogo', 56 ); ?><b><?php echo esc_html( $m['away']['name'] ); ?></b></div>
		</div>
		<div class="ckkq-hcard-foot"><span class="ckkq-btn-mini <?php echo ckkq_is_live( $m ) ? 'ckkq-live' : ''; ?>"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg><?php echo ckkq_is_live( $m ) ? 'Xem trực tiếp' : 'Vào phòng live'; ?></span></div>
	</a>
	<?php
	return ob_get_clean();
}

function ckkq_player( $m, $big = true ) {
	$sc = ckkq_has_score( $m );
	ob_start();
	?>
	<div class="ckkq-player <?php echo $big ? 'ckkq-player-big ' : ''; ?>ckkq-is-<?php echo esc_attr( ckkq_state( $m ) ); ?>" data-player data-mid="<?php echo (int) $m['id']; ?>" data-eid="<?php echo esc_attr( $m['eid'] ?? '' ); ?>" data-ty="<?php echo (int) ( $m['ty'] ?? 1 ); ?>">
		<script type="application/json" data-match><?php echo ckkq_match_json( $m ); ?></script>
		<div class="ckkq-player-stage">
			<div class="ckkq-player-vbox">
			<video class="ckkq-player-video" playsinline muted controls controlslist="nofullscreen nodownload noremoteplayback" disablepictureinpicture hidden></video>
			<div class="ckkq-player-cover ckkq-pos-<?php echo esc_attr( isset( CKKQ_COVER_PLACES[ get_theme_mod( 'ckkq_cover_pos', 'tr' ) ] ) ? get_theme_mod( 'ckkq_cover_pos', 'tr' ) : 'tr' ); ?>" aria-hidden="true">
				<span class="ckkq-pc-pill"><img src="<?php echo esc_url( CKKQ_URI . '/assets/img/logo@2x.webp' ); ?>" alt="<?php echo esc_attr( ckkq_brand() ); ?>" width="1104" height="240" loading="lazy"></span>
				<span class="ckkq-pc-live"><i></i>LIVE</span>
			</div>
			</div>
			<iframe class="ckkq-player-frame" hidden allow="autoplay; encrypted-media; fullscreen; picture-in-picture" referrerpolicy="no-referrer"></iframe>
			<div class="ckkq-player-scene" data-scene>
				<div class="ckkq-scene-bg"><div class="ckkq-scene-pitch"><i class="ckkq-pl-c"></i><i class="ckkq-pl-l"></i><i class="ckkq-pl-bl"></i><i class="ckkq-pl-br"></i><span class="ckkq-ball"></span></div></div>
				<div class="ckkq-scene-top">
					<span class="ckkq-scene-lg"><?php echo ckkq_img( $m['league']['logo'], $m['league']['name'], 'ckkq-ll', 20, 'league' ); ?><?php echo esc_html( $m['league']['name'] ); ?></span>
					<?php echo ckkq_status_badge( $m ); ?>
				</div>
				<div class="ckkq-scene-board">
					<div class="ckkq-scene-team"><?php echo ckkq_img( $m['home']['logo'], $m['home']['name'], 'ckkq-tlogo', 96 ); ?><b data-hn><?php echo esc_html( $m['home']['name'] ); ?></b></div>
					<div class="ckkq-scene-mid">
						<div class="ckkq-scene-score" <?php echo $sc ? '' : 'hidden'; ?>><b data-sh><?php echo esc_html( $m['gh'] ); ?></b><i>:</i><b data-sa><?php echo esc_html( $m['ga'] ); ?></b></div>
						<div class="ckkq-scene-count" data-count <?php echo $sc ? 'hidden' : ''; ?>><?php echo esc_html( $m['time'] ); ?></div>
						<button type="button" class="ckkq-scene-msg" data-msg data-retry>Đang kết nối tín hiệu…</button>
					</div>
					<div class="ckkq-scene-team"><?php echo ckkq_img( $m['away']['logo'], $m['away']['name'], 'ckkq-tlogo', 96 ); ?><b data-an><?php echo esc_html( $m['away']['name'] ); ?></b></div>
				</div>
			</div>
			<div class="ckkq-player-wm"><?php echo ckkq_logo_svg( 'wm' ); ?></div>
			<button type="button" class="ckkq-player-unmute" data-unmute hidden><svg viewBox="0 0 24 24"><path d="M11 5 6 9H2v6h4l5 4zM23 9l-6 6M17 9l6 6"/></svg>Bấm để bật tiếng</button>
		</div>
		<div class="ckkq-player-bar">
			<div class="ckkq-servers" data-servers><span class="ckkq-servers-l">Nguồn phát:</span><button type="button" class="ckkq-srv ckkq-on" disabled>Đang dò…</button></div>
			<div class="ckkq-player-tools">
				<button type="button" class="ckkq-tool" data-fs title="Toàn màn hình"><svg viewBox="0 0 24 24"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg><span>Toàn màn hình</span></button>
				<button type="button" class="ckkq-tool" data-theater title="Chế độ rạp"><svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/></svg><span>Rạp</span></button>
				<button type="button" class="ckkq-tool" data-share title="Chia sẻ"><svg viewBox="0 0 24 24"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.6 13.5 6.8 4M15.4 6.5l-6.8 4"/></svg><span>Chia sẻ</span></button>
			</div>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

function ckkq_zone( $desc ) {
	$desc = strtolower( (string) $desc );
	if ( '' === $desc ) {
		return '';
	}
	$rules = [
		'/relegation(?!.*group)|xuống hạng/' => 'ckkq-z4',
		'/champions league/' => 'ckkq-z1',
		'/europa league/' => 'ckkq-z2',
		'/conference/' => 'ckkq-z3',
		'/play-?off|qualif|knockout|round of 32/' => 'ckkq-z2',
		'/promotion|championship (group|round)|final ?series|next round|1\/8|round of 16|title/' => 'ckkq-z1',
	];
	foreach ( $rules as $re => $z ) {
		if ( preg_match( $re, $desc ) ) {
			return $z;
		}
	}
	return 'ckkq-z5';
}

function ckkq_desc_vi( $d ) {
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

function ckkq_form_html( $form, $limit = 5 ) {
	$out = '';
	foreach ( array_slice( str_split( strtoupper( (string) $form ) ), 0, $limit ) as $f ) {
		if ( $f && isset( [ 'W' => 1, 'D' => 1, 'L' => 1 ][ $f ] ) ) {
			$out .= '<i class="ckkq-f-' . esc_attr( strtolower( $f ) ) . '">'
				. esc_html( [ 'W' => 'T', 'D' => 'H', 'L' => 'B' ][ $f ] ) . '</i>';
		}
	}
	return $out;
}

function ckkq_standings_table( $st, $highlight = [], $limit = 0, $league = null ) {
	if ( ! $st || empty( $st['groups'] ) ) {
		return '<div class="ckkq-empty"><p>Chưa có bảng xếp hạng cho giải này.</p></div>';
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
		echo '<div data-tabs><div class="ckkq-tabs ckkq-sub" role="tablist">';
		$i = 0;
		foreach ( $groups as $g => $rows ) {
			echo '<button type="button" data-tab="g' . $i . '" class="' . ( $g === $open ? 'ckkq-on' : '' ) . '">'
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
		<div class="ckkq-stable" <?php echo $tabbed ? 'data-pane="g' . $i . '"' . ( $gname === $open ? '' : ' hidden' ) : ''; ?>>
			<?php if ( $multi && ! $tabbed ) : ?><h4 class="ckkq-stable-g"><?php echo esc_html( trim( $gname ) ); ?></h4><?php endif; ?>
			<table>
				<thead><tr><th class="ckkq-c-rk">#</th><th class="ckkq-c-tm">Đội</th><th>Tr</th><?php if ( ! $limit ) : ?><th class="ckkq-xs">T</th><th class="ckkq-xs">H</th><th class="ckkq-xs">B</th><th class="ckkq-sm">BT</th><?php endif; ?><th>HS</th><th class="ckkq-c-pts">Đ</th><?php if ( ! $limit ) : ?><th class="ckkq-sm">TB</th><th class="ckkq-sm ckkq-c-form">Phong độ</th><?php endif; ?></tr></thead>
				<tbody>
				<?php
				foreach ( $rows as $r ) :
					$zone = ckkq_zone( $r['desc'] );
					if ( $zone && ! $limit ) {
						$descs[ $r['desc'] ] = $zone;
					}
					$mv = 'up' === $r['st']
						? '<em class="ckkq-mv ckkq-up" title="Tăng hạng">▲</em>'
						: ( 'down' === $r['st'] ? '<em class="ckkq-mv ckkq-dn" title="Giảm hạng">▼</em>' : '' );
					?>
					<tr class="<?php echo esc_attr( $zone . ( in_array( (int) $r['tid'], $highlight, true ) ? ' ckkq-hl' : '' ) ); ?>" title="<?php echo esc_attr( ckkq_desc_vi( $r['desc'] ) ); ?>">
						<td class="ckkq-c-rk"><span><?php echo (int) $r['rk']; ?></span><?php echo $limit ? '' : $mv; ?></td>
						<td class="ckkq-c-tm"><?php echo ckkq_img( $r['team']['logo'], $r['team']['name'], 'ckkq-tl', 20 ); ?><b><?php echo esc_html( $r['team']['name'] ); ?></b></td>
						<td><?php echo (int) $r['pl']; ?></td>
						<?php if ( ! $limit ) : ?>
						<td class="ckkq-xs"><?php echo (int) $r['w']; ?></td>
						<td class="ckkq-xs"><?php echo (int) $r['d']; ?></td>
						<td class="ckkq-xs"><?php echo (int) $r['l']; ?></td>
						<td class="ckkq-sm"><?php echo (int) $r['gf'] . ':' . (int) $r['ga']; ?></td>
						<?php endif; ?>
						<td><?php echo ( $r['gd'] > 0 ? '+' : '' ) . (int) $r['gd']; ?></td>
						<td class="ckkq-c-pts"><b><?php echo (int) $r['pts']; ?></b></td>
						<?php if ( ! $limit ) : ?>
						<td class="ckkq-sm"><?php echo esc_html( $r['pl'] ? number_format( $r['pts'] / $r['pl'], 2, ',', '' ) : '0' ); ?></td>
						<td class="ckkq-sm ckkq-c-form"><?php echo ckkq_form_html( $r['form'] ); ?></td>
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
		<div class="ckkq-legend"><?php foreach ( $descs as $d => $z ) : ?><span><i class="<?php echo esc_attr( $z ); ?>"></i><?php echo esc_html( ckkq_desc_vi( $d ) ); ?></span><?php endforeach; ?><span class="ckkq-legend-n">Phong độ: trận mới nhất bên trái · TB = điểm trung bình/trận</span></div>
	<?php
	endif;
	return ob_get_clean();
}

function ckkq_logo_svg( $variant = '' ) {
	$i = CKKQ_URI . '/assets/img/';
	if ( has_custom_logo() ) {
		return wp_get_attachment_image( (int) get_theme_mod( 'custom_logo' ), 'full', false, [
			'class' => 'ckkq-logo-img',
			'alt' => ckkq_brand(),
			'loading' => 'eager',
		] );
	}
	if ( 'wm' === $variant ) {
		return '<img class="ckkq-logo-mark" src="' . esc_url( $i . 'logo@2x.webp' )
			. '" alt="' . esc_attr( ckkq_brand() ) . '" width="1104" height="240" loading="lazy">';
	}

	return '<img class="ckkq-logo-img' . ( $variant ? ' ckkq-' . esc_attr( $variant ) : '' ) . '" src="'
		. esc_url( $i . 'logo.webp' ) . '" srcset="' . esc_url( $i . 'logo.webp' ) . ' 1x, '
		. esc_url( $i . 'logo@2x.webp' ) . ' 2x" alt="' . esc_attr( ckkq_brand() )
		. '" width="202" height="44" fetchpriority="high">';
}

function ckkq_breadcrumb( $items ) {
	$all = array_merge( [ [ 'Trang chủ', home_url( '/' ) ] ], $items );
	$ld = [];
	$html = '<nav class="ckkq-crumb" aria-label="breadcrumb">';
	foreach ( $all as $i => $it ) {
		$ld[] = [ '@type' => 'ListItem', 'position' => $i + 1, 'name' => $it[0], 'item' => $it[1] ?? '' ];
		$html .= ( $i ? '<span class="ckkq-sep">/</span>' : '' )
			. (
				! empty( $it[1] ) && $i < count( $all ) - 1
					? '<a href="' . esc_url( $it[1] ) . '">' . esc_html( $it[0] ) . '</a>'
					: '<span>' . esc_html( $it[0] ) . '</span>'
			);
	}
	ckkq_ld( [ '@type' => 'BreadcrumbList', 'itemListElement' => $ld ] );
	return $html . '</nav>';
}

function ckkq_section_head( $title, $sub = '', $link = '', $link_text = 'Xem tất cả', $icon = '' ) {
	return '<div class="ckkq-shead"><div><h2>' . $icon . esc_html( $title ) . '</h2>'
		. ( $sub ? '<p>' . esc_html( $sub ) . '</p>' : '' ) . '</div>'
		. (
			$link
				? '<a class="ckkq-shead-more" href="' . esc_url( $link ) . '">' . esc_html( $link_text )
					. ' <svg viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></svg></a>'
				: ''
		) . '</div>';
}

function ckkq_day_block( $date, $type ) {
	$list = 'results' === $type
		? ckkq_matches_on( $date, function ( $m ) { return ckkq_is_done( $m ) || ckkq_is_off( $m ); } )
		: ckkq_matches_on( $date );
	$label = mb_strtolower( ckkq_date_label( $date, true ) );
	$title = ( 'results' === $type ? 'Kết quả ' : 'Lịch thi đấu ' ) . $label;
	$empty = 'results' === $type ? 'Chưa có trận nào kết thúc trong ngày này.' : 'Không có trận đấu nào trong ngày này.';
	$html = '<div class="ckkq-mc-h"><h2 class="ckkq-mc-title">' . esc_html( $title )
		. '</h2><label class="ckkq-filter"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg><input type="search" placeholder="Lọc đội / giải…" data-filter></label></div>'
		. '<div class="ckkq-mc-b">' . ckkq_groups_html( $list, $empty ) . '</div>';
	return [ 'html' => $html, 'count' => count( $list ), 'label' => $label ];
}

function ckkq_day_count( $date, $type ) {
	if ( 'results' !== $type ) {
		return count( ckkq_fx_index( $date ) );
	}
	return count( ckkq_matches_on( $date, function ( $m ) { return ckkq_is_done( $m ) || ckkq_is_off( $m ); } ) );
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'ckkq/v1', '/day', [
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
			ckkq_prefetch( [
				ckkq_fx_path( $r['date'] ),
				'live.json',
				'leagues.json',
				'hot.json',
				'video/livestream.json',
				'video/all.json'
			] );
			$res = rest_ensure_response( ckkq_day_block( $r['date'], $r['type'] ) );
			$res->header( 'Cache-Control', 'public, max-age=60' );
			return $res;
		},
	] );
} );
