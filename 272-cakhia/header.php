<?php
defined( 'ABSPATH' ) || exit;
$ck_view  = get_query_var( 'ck_view' );
$ck_live  = ck_live_matches();
$ck_bar = ck_tabbar_items();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'ck-' . ( $ck_view ?: ( is_front_page() ? 'home' : 'page' ) ) ); ?>>
<?php wp_body_open(); ?>
<div class="ck-bg-glow" aria-hidden="true"></div>
<div class="ck-bar" id="ck-top"><div class="ck-wrap"><span><?php echo esc_html( wp_date( 'd/m/Y' ) ); ?> · GMT+7</span><nav aria-label="Liên kết nhanh"><?php echo ck_menu_links( 'top' ); ?></nav></div></div>
<header class="ck-hdr">
	<div class="ck-wrap ck-hdr-in">
		<a class="ck-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( ck_brand() ); ?>"><?php echo ck_logo_svg(); ?></a>
		<nav class="ck-nav" aria-label="Chính">
			<?php foreach ( ck_menu( 'main' ) as $it ) : ?>
				<a href="<?php echo esc_url( $it['url'] ); ?>" class="<?php echo $it['here'] ? 'ck-on' : ''; ?>"<?php echo $it['here'] ? ' aria-current="page"' : ''; ?>>
					<?php echo esc_html( $it['label'] ); ?>
					<?php if ( $ck_live && home_url( 'truc-tiep/' ) === $it['url'] ) : ?><span class="ck-nav-count" data-live-count><?php echo count( $ck_live ); ?></span><?php endif; ?>
				</a>
			<?php endforeach; ?>
		</nav>
		<div class="ck-hdr-r">
			<button class="ck-hdr-search" type="button" data-open-search aria-label="Tìm trận đấu"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></button>
			<a class="ck-hdr-live" href="<?php echo esc_url( home_url( 'truc-tiep/' ) ); ?>"><i class="ck-dot"></i><b data-live-count><?php echo count( $ck_live ); ?></b> trận đang live</a>
			<?php echo ck_member_button(); ?>
		</div>
	</div>
	<?php if ( $ck_live ) : ?>
	<div class="ck-ticker" aria-label="Tỉ số trực tiếp">
		<div class="ck-ticker-label"><i class="ck-dot"></i>LIVE</div>
		<div class="ck-ticker-track"><div class="ck-ticker-run">
			<?php for ( $rep = 0; $rep < 2; $rep++ ) : foreach ( array_slice( $ck_live, 0, 24 ) as $m ) : ?>
				<a class="ck-tk" href="<?php echo esc_url( ck_url_match( $m ) ); ?>" data-mid="<?php echo (int) $m['id']; ?>" <?php echo $rep ? 'aria-hidden="true" tabindex="-1"' : ''; ?>>
					<?php echo ck_img( $m['home']['logo'], $m['home']['name'], 'ck-tl', 16 ); ?>
					<span class="ck-tk-n"><?php echo esc_html( $m['home']['name'] ); ?></span>
					<b class="ck-tk-s"><span data-sh><?php echo esc_html( $m['gh'] ); ?></span>-<span data-sa><?php echo esc_html( $m['ga'] ); ?></span></b>
					<span class="ck-tk-n"><?php echo esc_html( $m['away']['name'] ); ?></span>
					<?php echo ck_img( $m['away']['logo'], $m['away']['name'], 'ck-tl', 16 ); ?>
					<em data-st><?php echo esc_html( ck_status_text( $m ) ); ?></em>
				</a>
			<?php endforeach; endfor; ?>
		</div></div>
	</div>
	<?php endif; ?>
</header>
<nav class="ck-tabbar" aria-label="Điều hướng nhanh">
	<?php foreach ( $ck_bar as [ $label, $url, $path ] ) : $on = ck_menu_here( $url ); ?>
		<a href="<?php echo esc_url( $url ); ?>" class="<?php echo $on ? 'ck-on' : ''; ?>">
			<svg viewBox="0 0 24 24"><?php echo $path; ?></svg>
			<span><?php echo esc_html( $label ); ?></span>
			<?php if ( $ck_live && 'Trực tiếp' === $label ) : ?><i class="ck-tabbar-dot"></i><?php endif; ?>
		</a>
	<?php endforeach; ?>
</nav>
<main class="ck-main" id="main">
