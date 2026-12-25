<?php
defined( 'ABSPATH' ) || exit;
$ckkq_view  = get_query_var( 'ckkq_view' );
$ckkq_live  = ckkq_live_matches();
$ckkq_bar = ckkq_tabbar_items();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'ckkq-' . ( $ckkq_view ?: ( is_front_page() ? 'home' : 'page' ) ) ); ?>>
<?php wp_body_open(); ?>
<div class="ckkq-bg-glow" aria-hidden="true"></div>
<div id="ckkq-top"></div>
<header class="ckkq-hdr">
	<div class="ckkq-wrap ckkq-hdr-in">
		<a class="ckkq-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( ckkq_brand() ); ?>"><?php echo ckkq_logo_svg(); ?></a>
		<nav class="ckkq-nav" aria-label="Chính">
			<?php foreach ( ckkq_menu( 'main' ) as $it ) : ?>
				<a href="<?php echo esc_url( $it['url'] ); ?>" class="<?php echo $it['here'] ? 'ckkq-on' : ''; ?>"<?php echo $it['here'] ? ' aria-current="page"' : ''; ?>>
					<?php echo esc_html( $it['label'] ); ?>
					<?php if ( $ckkq_live && home_url( 'truc-tiep/' ) === $it['url'] ) : ?><span class="ckkq-nav-count" data-live-count><?php echo count( $ckkq_live ); ?></span><?php endif; ?>
				</a>
			<?php endforeach; ?>
		</nav>
		<div class="ckkq-hdr-r">
			<button class="ckkq-hdr-search" type="button" data-open-search aria-label="Tìm trận đấu"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></button>
			<?php echo ckkq_member_button(); ?>
		</div>
	</div>

</header>
<nav class="ckkq-tabbar" aria-label="Điều hướng nhanh">
	<?php foreach ( $ckkq_bar as [ $label, $url, $path ] ) : $on = ckkq_menu_here( $url ); ?>
		<a href="<?php echo esc_url( $url ); ?>" class="<?php echo $on ? 'ckkq-on' : ''; ?>">
			<svg viewBox="0 0 24 24"><?php echo $path; ?></svg>
			<span><?php echo esc_html( $label ); ?></span>
			<?php if ( $ckkq_live && 'Trực tiếp' === $label ) : ?><i class="ckkq-tabbar-dot"></i><?php endif; ?>
		</a>
	<?php endforeach; ?>
</nav>
<main class="ckkq-main" id="main">
