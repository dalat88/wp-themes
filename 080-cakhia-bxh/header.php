<?php
defined( 'ABSPATH' ) || exit;
$ckbx_view  = get_query_var( 'ckbx_view' );
$ckbx_live  = ckbx_live_matches();
$ckbx_bar = ckbx_tabbar_items();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'ckbx-' . ( $ckbx_view ?: ( is_front_page() ? 'home' : 'page' ) ) ); ?>>
<?php wp_body_open(); ?>
<div class="ckbx-bg-glow" aria-hidden="true"></div>
<div class="ckbx-bar" id="ckbx-top"><div class="ckbx-wrap"><span><?php echo esc_html( wp_date( 'd/m/Y' ) ); ?> · GMT+7</span><nav aria-label="Liên kết nhanh"><?php echo ckbx_menu_links( 'top' ); ?></nav></div></div>
<header class="ckbx-hdr">
	<div class="ckbx-wrap ckbx-hdr-in">
		<a class="ckbx-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( ckbx_brand() ); ?>"><?php echo ckbx_logo_svg(); ?></a>
		<nav class="ckbx-nav" aria-label="Chính">
			<?php foreach ( ckbx_menu( 'main' ) as $it ) : ?>
				<a href="<?php echo esc_url( $it['url'] ); ?>" class="<?php echo $it['here'] ? 'ckbx-on' : ''; ?>"<?php echo $it['here'] ? ' aria-current="page"' : ''; ?>>
					<?php echo esc_html( $it['label'] ); ?>
					<?php if ( $ckbx_live && home_url( 'truc-tiep/' ) === $it['url'] ) : ?><span class="ckbx-nav-count" data-live-count><?php echo count( $ckbx_live ); ?></span><?php endif; ?>
				</a>
			<?php endforeach; ?>
		</nav>
		<div class="ckbx-hdr-r">
			<button class="ckbx-hdr-search" type="button" data-open-search aria-label="Tìm trận đấu"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></button>
			<?php echo ckbx_member_button(); ?>
		</div>
	</div>

</header>
<nav class="ckbx-tabbar" aria-label="Điều hướng nhanh">
	<?php foreach ( $ckbx_bar as [ $label, $url, $path ] ) : $on = ckbx_menu_here( $url ); ?>
		<a href="<?php echo esc_url( $url ); ?>" class="<?php echo $on ? 'ckbx-on' : ''; ?>">
			<svg viewBox="0 0 24 24"><?php echo $path; ?></svg>
			<span><?php echo esc_html( $label ); ?></span>
			<?php if ( $ckbx_live && 'Trực tiếp' === $label ) : ?><i class="ckbx-tabbar-dot"></i><?php endif; ?>
		</a>
	<?php endforeach; ?>
</nav>
<main class="ckbx-main" id="main">
