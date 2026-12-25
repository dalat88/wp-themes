<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function xs_header(): void {
	$name    = get_bloginfo( 'name' );
	$h1      = $GLOBALS['xs_h1'][0] ?? '';
	$lead    = $GLOBALS['xs_h1'][1] ?? '';
	?>
	<div class="xs-hbar">
		<div class="xs-wrap xs-hbar-in">
			<?php if ( '' !== $h1 ) : ?>
				<div class="xs-hbar-t"><h1 class="xs-h1"><?php echo esc_html( $h1 ); ?></h1><?php if ( '' !== $lead ) : ?><span class="xs-hbar-lead"><?php echo esc_html( $lead ); ?></span><?php endif; ?></div>
			<?php else : ?>
				<p class="xs-h1"><?php echo esc_html( $name ); ?> – Kết quả xổ số 3 miền</p>
			<?php endif; ?>
			<nav class="xs-hbar-links" aria-label="Liên kết nhanh"><?php echo xs_menu_links( 'top' ); ?></nav>
			<span class="xs-hbar-date"><?php echo esc_html( xs_t_date_long( xs_today() ) ); ?></span>
		</div>
	</div>
	<header class="xs-header" id="masthead">
		<div class="xs-wrap xs-header-in">
			<a class="xs-logo" href="<?php echo esc_url( xs_url() ); ?>" rel="home" aria-label="<?php echo esc_attr( $name ); ?> – Trang chủ">
				<?php echo xs_logo(); ?>
			</a>
			<nav class="xs-navwrap" aria-label="Menu chính">
				<ul class="xs-nav" id="xs-nav">
					<?php foreach ( xs_menu( 'main' ) as $item ) : ?>
						<li class="<?php echo $item['kids'] ? 'has-sub' : ''; ?>">
							<a href="<?php echo esc_url( $item['url'] ); ?>" class="xs-nav-a"<?php echo $item['here'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $item['label'] ); ?></a>
							<?php if ( $item['kids'] ) : ?>
								<ul class="xs-nav-sub">
									<?php foreach ( $item['kids'] as $kid ) : ?>
										<li><a href="<?php echo esc_url( $kid['url'] ); ?>"><?php echo esc_html( $kid['label'] ); ?></a></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>
			<div class="xs-header-act">
				<a class="xs-livebtn" href="<?php echo esc_url( xs_url( 'quay-thu-xo-so' ) ); ?>"><i aria-hidden="true"></i>Quay thử</a>
				<?php echo xs_member_button(); ?>
				<button type="button" class="xs-iconbtn" data-xs-theme aria-label="Chế độ ngày / đêm" title="Ngày / đêm">
					<svg class="xs-mode-sun" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><circle cx="12" cy="12" r="4.2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M12 2.5v2.2M12 19.3v2.2M2.5 12h2.2M19.3 12h2.2M5.3 5.3l1.6 1.6M17.1 17.1l1.6 1.6M5.3 18.7l1.6-1.6M17.1 6.9l1.6-1.6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
					<svg class="xs-mode-moon" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
				</button>
				<button type="button" class="xs-iconbtn xs-menubtn" aria-controls="xs-nav" aria-expanded="false" aria-label="Mở menu">
					<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="M3 6h18v1.8H3zm0 5.1h18v1.8H3zm0 5.1h18V18H3z"/></svg>
				</button>
			</div>
		</div>
	</header>
	<?php
	echo xs_cached_fragment( 'mq', 'xs_marquee' );
}

function xs_marquee(): string {
	$wd    = xs_date_weekday( xs_today() );
	$items = array( '<b>' . esc_html( xs_t_weekday( $wd ) . ', ' . xs_t_date( xs_today() ) ) . '</b>' );
	foreach ( array( 'mn', 'mt', 'mb' ) as $region ) {
		$names   = implode( ', ', array_map( 'xs_t_province', xs_schedule( $region, $wd ) ) );
		$items[] = '<a href="' . esc_url( xs_url_region( $region ) ) . '">' . esc_html( xs_t_code( $region ) . ' ' . xs_regions()[ $region ]['start'] ) . '</a> ' . esc_html( $names ) . ' · ' . xs_phase_label( $region );
	}
	foreach ( array( 'mb', 'mt', 'mn' ) as $region ) {
		$d = xs_region_last_complete( $region );
		if ( $d ) {
			$sps = array();
			foreach ( $d['ps'] as $slug => $prizes ) {
				$sps[] = ( 'mb' === $region ? '' : xs_t_province( (string) $slug, true ) . ' ' ) . '<em>' . esc_html( xs_column_special( (array) $prizes ) ) . '</em>';
			}
			$items[] = 'ĐB ' . esc_html( xs_t_code( $region ) . ' ' . xs_t_date( $d['d'] ) ) . ': ' . implode( ', ', $sps );
		}
	}
	foreach ( xs_vl_games() as $game => $g ) {
		$v = xs_vl_is( $game, 'jackpot' ) ? ( xs_vl_draws( $game, 1 )[0] ?? null ) : null;
		if ( $v && '' !== $v['jackpot'] ) {
			$items[] = 'Jackpot ' . esc_html( $g['name'] ) . ': <em>' . esc_html( xs_t_money( $v['jackpot'] ) ) . '</em>';
		}
	}
	$track = '<span class="xs-mq-i">' . implode( '</span><span class="xs-mq-i">', $items ) . '</span>';
	return '<div class="xs-mq" role="region" aria-label="Thông báo"><div class="xs-wrap xs-mq-in"><span class="xs-mq-label">Thông báo</span><div class="xs-mq-view"><div class="xs-mq-track">' . $track . '<span class="xs-mq-dup" aria-hidden="true">' . $track . '</span></div></div></div></div>';
}

function xs_footer(): void {
	?>
	<footer class="xs-footer">
		<div class="xs-footer-in">
			<div class="xs-footer-brand">
				<a class="xs-logo xs-logo-footer" href="<?php echo esc_url( xs_url() ); ?>"><?php echo xs_logo( 52 ); ?></a>
			</div>
			<?php foreach ( xs_menu( 'foot' ) as $col ) : ?>
				<nav class="xs-footer-col" aria-label="<?php echo esc_attr( $col['label'] ); ?>">
					<h2><?php echo esc_html( $col['label'] ); ?></h2>
					<ul>
						<?php foreach ( $col['kids'] as $item ) : ?>
							<li><a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endforeach; ?>
			<?php
			if ( is_active_sidebar( 'xs-footer' ) ) {
				dynamic_sidebar( 'xs-footer' );
			}
			?>
		</div>
		<div class="xs-footer-bar">
			<span>© <?php echo esc_html( xs_now()->format( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?></span>
			<?php echo xs_menu_links( 'legal' ); ?>
			<span>18+</span>
		</div>
	</footer>
	<?php
}

function xs_layout( string $main ): string {
	$main .= xs_chat_section() . xs_page_intro();
	$l = xs_cached_fragment( 'sl', 'xs_sidebar_left' );
	$r = xs_cached_fragment( 'sr', 'xs_sidebar_right' );
	switch ( xs_style() ) {
		case 'modern':
			return '<div class="xs-layout xs-layout-rail"><div class="xs-main">' . $main . '</div><div class="xs-rail">' . $r . $l . '</div></div>';
		case 'paper':
			return '<div class="xs-layout xs-layout-paper"><div class="xs-main">' . $main . '</div><div class="xs-below">' . $r . $l . '</div></div>';
	}
	return '<div class="xs-layout"><div class="xs-main">' . $main . '</div>' . $l . $r . '</div>';
}

function xs_editorial_summary(): void {
    if (!is_page() || defined('RANK_MATH_VERSION') || defined('WPSEO_VERSION') || defined('AIOSEO_VERSION')) return;
    $page = get_queried_object();
    if (!$page instanceof WP_Post) return;
    $descriptions = [
        'gioi-thieu' => 'Cách tìm kỳ quay của từng tỉnh trên cả ba miền và đọc lại số liệu theo đài trên trang Xổ Số.',
        'lien-he' => 'Báo chênh lệch giữa bảng và kết quả dò, giữ kín số trên vé.',
        'dieu-khoan-su-dung' => 'Phạm vi dò vé, sử dụng bản in và đối chiếu với đơn vị phát hành.',
        'chinh-sach-bao-mat' => 'Kiểm tra dữ liệu trong liên kết dò vé, lịch sử và bản sao trên máy dùng chung.',
        'choi-co-trach-nhiem' => 'Giữ giới hạn chi tiêu và phân biệt bảng thống kê với kết quả tương lai.',
    ];
    if (isset($descriptions[$page->post_name])) echo '<meta name="description" content="' . esc_attr($descriptions[$page->post_name]) . '">' . PHP_EOL;
}
add_action('wp_head','xs_editorial_summary',30);
