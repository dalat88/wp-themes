<?php
defined( 'ABSPATH' ) || exit;
$ckst_view  = get_query_var( 'ckst_view' );
$ckst_live  = ckst_live_matches();
$ckst_bar = ckst_tabbar_items();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'ckst-' . ( $ckst_view ?: ( is_front_page() ? 'home' : 'page' ) ) ); ?>>
<?php wp_body_open(); ?>
<div class="ckst-bg-glow" aria-hidden="true"></div>
<div id="ckst-top"></div>
<header class="ckst-hdr">
	<div class="ckst-wrap ckst-hdr-in">
		<a class="ckst-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( ckst_brand() ); ?>"><?php echo ckst_logo_svg(); ?></a>
		<nav class="ckst-nav" aria-label="Chính">
			<?php foreach ( ckst_menu( 'main' ) as $it ) : ?>
				<a href="<?php echo esc_url( $it['url'] ); ?>" class="<?php echo $it['here'] ? 'ckst-on' : ''; ?>"<?php echo $it['here'] ? ' aria-current="page"' : ''; ?>>
					<?php echo esc_html( $it['label'] ); ?>
					<?php if ( $ckst_live && home_url( 'truc-tiep/' ) === $it['url'] ) : ?><span class="ckst-nav-count" data-live-count><?php echo count( $ckst_live ); ?></span><?php endif; ?>
				</a>
			<?php endforeach; ?>
		</nav>
		<div class="ckst-hdr-r">
			<button class="ckst-hdr-search" type="button" data-open-search aria-label="Tìm trận đấu"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></button>
			<?php echo ckst_member_button(); ?>
		</div>
	</div>
	<?php if ( $ckst_live ) : ?>
	<div class="ckst-ticker" aria-label="Tỉ số trực tiếp">
		<div class="ckst-ticker-label"><i class="ckst-dot"></i>LIVE</div>
		<div class="ckst-ticker-track"><div class="ckst-ticker-run">
			<?php for ( $rep = 0; $rep < 2; $rep++ ) : foreach ( array_slice( $ckst_live, 0, 24 ) as $m ) : ?>
				<a class="ckst-tk" href="<?php echo esc_url( ckst_url_match( $m ) ); ?>" data-mid="<?php echo (int) $m['id']; ?>" <?php echo $rep ? 'aria-hidden="true" tabindex="-1"' : ''; ?>>
					<?php echo ckst_img( $m['home']['logo'], $m['home']['name'], 'ckst-tl', 16 ); ?>
					<span class="ckst-tk-n"><?php echo esc_html( $m['home']['name'] ); ?></span>
					<b class="ckst-tk-s"><span data-sh><?php echo esc_html( $m['gh'] ); ?></span>-<span data-sa><?php echo esc_html( $m['ga'] ); ?></span></b>
					<span class="ckst-tk-n"><?php echo esc_html( $m['away']['name'] ); ?></span>
					<?php echo ckst_img( $m['away']['logo'], $m['away']['name'], 'ckst-tl', 16 ); ?>
					<em data-st><?php echo esc_html( ckst_status_text( $m ) ); ?></em>
				</a>
			<?php endforeach; endfor; ?>
		</div></div>
	</div>
	<?php endif; ?>
</header>
<nav class="ckst-tabbar" aria-label="Điều hướng nhanh">
	<?php foreach ( $ckst_bar as [ $label, $url, $path ] ) : $on = ckst_menu_here( $url ); ?>
		<a href="<?php echo esc_url( $url ); ?>" class="<?php echo $on ? 'ckst-on' : ''; ?>">
			<svg viewBox="0 0 24 24"><?php echo $path; ?></svg>
			<span><?php echo esc_html( $label ); ?></span>
			<?php if ( $ckst_live && 'Trực tiếp' === $label ) : ?><i class="ckst-tabbar-dot"></i><?php endif; ?>
		</a>
	<?php endforeach; ?>
</nav>
<main class="ckst-main" id="main">
