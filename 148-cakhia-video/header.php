<?php
defined( 'ABSPATH' ) || exit;
$ckvd_view  = get_query_var( 'ckvd_view' );
$ckvd_live  = ckvd_live_matches();
$ckvd_bar = ckvd_tabbar_items();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'ckvd-' . ( $ckvd_view ?: ( is_front_page() ? 'home' : 'page' ) ) ); ?>>
<?php wp_body_open(); ?>
<div class="ckvd-bg-glow" aria-hidden="true"></div>
<div class="ckvd-bar" id="ckvd-top"><div class="ckvd-wrap"><span><?php echo esc_html( wp_date( 'd/m/Y' ) ); ?> · GMT+7</span><nav aria-label="Liên kết nhanh"><?php echo ckvd_menu_links( 'top' ); ?></nav></div></div>
<header class="ckvd-hdr">
	<div class="ckvd-wrap ckvd-hdr-in">
		<a class="ckvd-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( ckvd_brand() ); ?>"><?php echo ckvd_logo_svg(); ?></a>
		<nav class="ckvd-nav" aria-label="Chính">
			<?php foreach ( ckvd_menu( 'main' ) as $it ) : ?>
				<a href="<?php echo esc_url( $it['url'] ); ?>" class="<?php echo $it['here'] ? 'ckvd-on' : ''; ?>"<?php echo $it['here'] ? ' aria-current="page"' : ''; ?>>
					<?php echo esc_html( $it['label'] ); ?>
					<?php if ( $ckvd_live && home_url( 'truc-tiep/' ) === $it['url'] ) : ?><span class="ckvd-nav-count" data-live-count><?php echo count( $ckvd_live ); ?></span><?php endif; ?>
				</a>
			<?php endforeach; ?>
		</nav>
		<div class="ckvd-hdr-r">
			<button class="ckvd-hdr-search" type="button" data-open-search aria-label="Tìm trận đấu"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></button>
			<?php echo ckvd_member_button(); ?>
		</div>
	</div>

</header>
<nav class="ckvd-tabbar" aria-label="Điều hướng nhanh">
	<?php foreach ( $ckvd_bar as [ $label, $url, $path ] ) : $on = ckvd_menu_here( $url ); ?>
		<a href="<?php echo esc_url( $url ); ?>" class="<?php echo $on ? 'ckvd-on' : ''; ?>">
			<svg viewBox="0 0 24 24"><?php echo $path; ?></svg>
			<span><?php echo esc_html( $label ); ?></span>
			<?php if ( $ckvd_live && 'Trực tiếp' === $label ) : ?><i class="ckvd-tabbar-dot"></i><?php endif; ?>
		</a>
	<?php endforeach; ?>
</nav>
<main class="ckvd-main" id="main">
