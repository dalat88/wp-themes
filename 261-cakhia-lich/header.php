<?php
defined( 'ABSPATH' ) || exit;
$ckli_view  = get_query_var( 'ckli_view' );
$ckli_live  = ckli_live_matches();
$ckli_bar = ckli_tabbar_items();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'ckli-' . ( $ckli_view ?: ( is_front_page() ? 'home' : 'page' ) ) ); ?>>
<?php wp_body_open(); ?>
<div class="ckli-bg-glow" aria-hidden="true"></div>
<div class="ckli-bar" id="ckli-top"><div class="ckli-wrap"><span><?php echo esc_html( wp_date( 'd/m/Y' ) ); ?> · GMT+7</span><nav aria-label="Liên kết nhanh"><?php echo ckli_menu_links( 'top' ); ?></nav></div></div>
<header class="ckli-hdr">
	<div class="ckli-wrap ckli-hdr-in">
		<a class="ckli-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( ckli_brand() ); ?>"><?php echo ckli_logo_svg(); ?></a>
		<nav class="ckli-nav" aria-label="Chính">
			<?php foreach ( ckli_menu( 'main' ) as $it ) : ?>
				<a href="<?php echo esc_url( $it['url'] ); ?>" class="<?php echo $it['here'] ? 'ckli-on' : ''; ?>"<?php echo $it['here'] ? ' aria-current="page"' : ''; ?>>
					<?php echo esc_html( $it['label'] ); ?>
					<?php if ( $ckli_live && home_url( 'truc-tiep/' ) === $it['url'] ) : ?><span class="ckli-nav-count" data-live-count><?php echo count( $ckli_live ); ?></span><?php endif; ?>
				</a>
			<?php endforeach; ?>
		</nav>
		<div class="ckli-hdr-r">
			<button class="ckli-hdr-search" type="button" data-open-search aria-label="Tìm trận đấu"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></button>
			<?php echo ckli_member_button(); ?>
		</div>
	</div>

</header>
<nav class="ckli-tabbar" aria-label="Điều hướng nhanh">
	<?php foreach ( $ckli_bar as [ $label, $url, $path ] ) : $on = ckli_menu_here( $url ); ?>
		<a href="<?php echo esc_url( $url ); ?>" class="<?php echo $on ? 'ckli-on' : ''; ?>">
			<svg viewBox="0 0 24 24"><?php echo $path; ?></svg>
			<span><?php echo esc_html( $label ); ?></span>
			<?php if ( $ckli_live && 'Trực tiếp' === $label ) : ?><i class="ckli-tabbar-dot"></i><?php endif; ?>
		</a>
	<?php endforeach; ?>
</nav>
<main class="ckli-main" id="main">
