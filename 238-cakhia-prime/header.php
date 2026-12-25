<?php
defined( 'ABSPATH' ) || exit;
$ckpr_view  = get_query_var( 'ckpr_view' );
$ckpr_live  = ckpr_live_matches();
$ckpr_bar = ckpr_tabbar_items();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'ckpr-' . ( $ckpr_view ?: ( is_front_page() ? 'home' : 'page' ) ) ); ?>>
<?php wp_body_open(); ?>
<div class="ckpr-bg-glow" aria-hidden="true"></div>
<div id="ckpr-top"></div>
<header class="ckpr-hdr">
	<div class="ckpr-wrap ckpr-hdr-in">
		<a class="ckpr-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( ckpr_brand() ); ?>"><?php echo ckpr_logo_svg(); ?></a>
		<nav class="ckpr-nav" aria-label="Chính">
			<?php foreach ( ckpr_menu( 'main' ) as $it ) : ?>
				<a href="<?php echo esc_url( $it['url'] ); ?>" class="<?php echo $it['here'] ? 'ckpr-on' : ''; ?>"<?php echo $it['here'] ? ' aria-current="page"' : ''; ?>>
					<?php echo esc_html( $it['label'] ); ?>
					<?php if ( $ckpr_live && home_url( 'truc-tiep/' ) === $it['url'] ) : ?><span class="ckpr-nav-count" data-live-count><?php echo count( $ckpr_live ); ?></span><?php endif; ?>
				</a>
			<?php endforeach; ?>
		</nav>
		<div class="ckpr-hdr-r">
			<button class="ckpr-hdr-search" type="button" data-open-search aria-label="Tìm trận đấu"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></button>
			<?php echo ckpr_member_button(); ?>
		</div>
	</div>
	<?php if ( $ckpr_live ) : ?>
	<div class="ckpr-ticker" aria-label="Tỉ số trực tiếp">
		<div class="ckpr-ticker-label"><i class="ckpr-dot"></i>LIVE</div>
		<div class="ckpr-ticker-track"><div class="ckpr-ticker-run">
			<?php for ( $rep = 0; $rep < 2; $rep++ ) : foreach ( array_slice( $ckpr_live, 0, 24 ) as $m ) : ?>
				<a class="ckpr-tk" href="<?php echo esc_url( ckpr_url_match( $m ) ); ?>" data-mid="<?php echo (int) $m['id']; ?>" <?php echo $rep ? 'aria-hidden="true" tabindex="-1"' : ''; ?>>
					<?php echo ckpr_img( $m['home']['logo'], $m['home']['name'], 'ckpr-tl', 16 ); ?>
					<span class="ckpr-tk-n"><?php echo esc_html( $m['home']['name'] ); ?></span>
					<b class="ckpr-tk-s"><span data-sh><?php echo esc_html( $m['gh'] ); ?></span>-<span data-sa><?php echo esc_html( $m['ga'] ); ?></span></b>
					<span class="ckpr-tk-n"><?php echo esc_html( $m['away']['name'] ); ?></span>
					<?php echo ckpr_img( $m['away']['logo'], $m['away']['name'], 'ckpr-tl', 16 ); ?>
					<em data-st><?php echo esc_html( ckpr_status_text( $m ) ); ?></em>
				</a>
			<?php endforeach; endfor; ?>
		</div></div>
	</div>
	<?php endif; ?>
</header>
<nav class="ckpr-tabbar" aria-label="Điều hướng nhanh">
	<?php foreach ( $ckpr_bar as [ $label, $url, $path ] ) : $on = ckpr_menu_here( $url ); ?>
		<a href="<?php echo esc_url( $url ); ?>" class="<?php echo $on ? 'ckpr-on' : ''; ?>">
			<svg viewBox="0 0 24 24"><?php echo $path; ?></svg>
			<span><?php echo esc_html( $label ); ?></span>
			<?php if ( $ckpr_live && 'Trực tiếp' === $label ) : ?><i class="ckpr-tabbar-dot"></i><?php endif; ?>
		</a>
	<?php endforeach; ?>
</nav>
<main class="ckpr-main" id="main">
