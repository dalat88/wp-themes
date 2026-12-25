<?php
defined( 'ABSPATH' ) || exit;
$ckgd_view  = get_query_var( 'ckgd_view' );
$ckgd_live  = ckgd_live_matches();
$ckgd_bar = ckgd_tabbar_items();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'ckgd-' . ( $ckgd_view ?: ( is_front_page() ? 'home' : 'page' ) ) ); ?>>
<?php wp_body_open(); ?>
<div class="ckgd-bg-glow" aria-hidden="true"></div>
<div id="ckgd-top"></div>
<header class="ckgd-hdr">
	<div class="ckgd-wrap ckgd-hdr-in">
		<a class="ckgd-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( ckgd_brand() ); ?>"><?php echo ckgd_logo_svg(); ?></a>
		<nav class="ckgd-nav" aria-label="Chính">
			<?php foreach ( ckgd_menu( 'main' ) as $it ) : ?>
				<a href="<?php echo esc_url( $it['url'] ); ?>" class="<?php echo $it['here'] ? 'ckgd-on' : ''; ?>"<?php echo $it['here'] ? ' aria-current="page"' : ''; ?>>
					<?php echo esc_html( $it['label'] ); ?>
					<?php if ( $ckgd_live && home_url( 'truc-tiep/' ) === $it['url'] ) : ?><span class="ckgd-nav-count" data-live-count><?php echo count( $ckgd_live ); ?></span><?php endif; ?>
				</a>
			<?php endforeach; ?>
		</nav>
		<div class="ckgd-hdr-r">
			<button class="ckgd-hdr-search" type="button" data-open-search aria-label="Tìm trận đấu"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></button>
			<?php echo ckgd_member_button(); ?>
		</div>
	</div>

</header>
<nav class="ckgd-tabbar" aria-label="Điều hướng nhanh">
	<?php foreach ( $ckgd_bar as [ $label, $url, $path ] ) : $on = ckgd_menu_here( $url ); ?>
		<a href="<?php echo esc_url( $url ); ?>" class="<?php echo $on ? 'ckgd-on' : ''; ?>">
			<svg viewBox="0 0 24 24"><?php echo $path; ?></svg>
			<span><?php echo esc_html( $label ); ?></span>
			<?php if ( $ckgd_live && 'Trực tiếp' === $label ) : ?><i class="ckgd-tabbar-dot"></i><?php endif; ?>
		</a>
	<?php endforeach; ?>
</nav>
<main class="ckgd-main" id="main">
