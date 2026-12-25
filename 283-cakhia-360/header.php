<?php
defined( 'ABSPATH' ) || exit;
$ckts_view  = get_query_var( 'ckts_view' );
$ckts_live  = ckts_live_matches();
$ckts_bar = ckts_tabbar_items();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'ckts-' . ( $ckts_view ?: ( is_front_page() ? 'home' : 'page' ) ) ); ?>>
<?php wp_body_open(); ?>
<div class="ckts-bg-glow" aria-hidden="true"></div>
<div id="ckts-top"></div>
<header class="ckts-hdr">
	<div class="ckts-wrap ckts-hdr-in">
		<a class="ckts-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( ckts_brand() ); ?>"><?php echo ckts_logo_svg(); ?></a>
		<nav class="ckts-nav" aria-label="Chính">
			<?php foreach ( ckts_menu( 'main' ) as $it ) : ?>
				<a href="<?php echo esc_url( $it['url'] ); ?>" class="<?php echo $it['here'] ? 'ckts-on' : ''; ?>"<?php echo $it['here'] ? ' aria-current="page"' : ''; ?>>
					<?php echo esc_html( $it['label'] ); ?>
					<?php if ( $ckts_live && home_url( 'truc-tiep/' ) === $it['url'] ) : ?><span class="ckts-nav-count" data-live-count><?php echo count( $ckts_live ); ?></span><?php endif; ?>
				</a>
			<?php endforeach; ?>
		</nav>
		<div class="ckts-hdr-r">
			<button class="ckts-hdr-search" type="button" data-open-search aria-label="Tìm trận đấu"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></button>
			<?php echo ckts_member_button(); ?>
		</div>
	</div>
	<?php if ( $ckts_live ) : ?>
	<div class="ckts-ticker" aria-label="Tỉ số trực tiếp">
		<div class="ckts-ticker-label"><i class="ckts-dot"></i>LIVE</div>
		<div class="ckts-ticker-track"><div class="ckts-ticker-run">
			<?php for ( $rep = 0; $rep < 2; $rep++ ) : foreach ( array_slice( $ckts_live, 0, 24 ) as $m ) : ?>
				<a class="ckts-tk" href="<?php echo esc_url( ckts_url_match( $m ) ); ?>" data-mid="<?php echo (int) $m['id']; ?>" <?php echo $rep ? 'aria-hidden="true" tabindex="-1"' : ''; ?>>
					<?php echo ckts_img( $m['home']['logo'], $m['home']['name'], 'ckts-tl', 16 ); ?>
					<span class="ckts-tk-n"><?php echo esc_html( $m['home']['name'] ); ?></span>
					<b class="ckts-tk-s"><span data-sh><?php echo esc_html( $m['gh'] ); ?></span>-<span data-sa><?php echo esc_html( $m['ga'] ); ?></span></b>
					<span class="ckts-tk-n"><?php echo esc_html( $m['away']['name'] ); ?></span>
					<?php echo ckts_img( $m['away']['logo'], $m['away']['name'], 'ckts-tl', 16 ); ?>
					<em data-st><?php echo esc_html( ckts_status_text( $m ) ); ?></em>
				</a>
			<?php endforeach; endfor; ?>
		</div></div>
	</div>
	<?php endif; ?>
</header>
<nav class="ckts-tabbar" aria-label="Điều hướng nhanh">
	<?php foreach ( $ckts_bar as [ $label, $url, $path ] ) : $on = ckts_menu_here( $url ); ?>
		<a href="<?php echo esc_url( $url ); ?>" class="<?php echo $on ? 'ckts-on' : ''; ?>">
			<svg viewBox="0 0 24 24"><?php echo $path; ?></svg>
			<span><?php echo esc_html( $label ); ?></span>
			<?php if ( $ckts_live && 'Trực tiếp' === $label ) : ?><i class="ckts-tabbar-dot"></i><?php endif; ?>
		</a>
	<?php endforeach; ?>
</nav>
<main class="ckts-main" id="main">
