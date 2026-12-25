<?php
defined( 'ABSPATH' ) || exit;
add_action( 'get_footer', static function () {
    if ( is_front_page() && is_page() && ! ckdd_ctx()['id'] ) {
        $page = get_queried_object();
        if ( $page && trim( $page->post_content ) !== '' ) {
            echo '<section class="ckdd-wrap ckdd-page-copy"><div class="ckdd-card ckdd-prose">' . apply_filters( 'the_content', $page->post_content ) . '</div></section>';
        }
    } else {
        ckdd_page_content_block();
    }
} );
$ckdd_view  = get_query_var( 'ckdd_view' );
$ckdd_live  = ckdd_live_matches();
$ckdd_bar = ckdd_tabbar_items();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'ckdd-' . ( $ckdd_view ?: ( is_front_page() ? 'home' : 'page' ) ) ); ?>>
<?php wp_body_open(); ?>
<div class="ckdd-bg-glow" aria-hidden="true"></div>
<div id="ckdd-top"></div>
<header class="ckdd-hdr">
	<div class="ckdd-wrap ckdd-hdr-in">
		<a class="ckdd-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( ckdd_brand() ); ?>"><?php echo ckdd_logo_svg(); ?></a>
		<nav class="ckdd-nav" aria-label="Chính">
			<?php foreach ( ckdd_menu( 'main' ) as $it ) : ?>
				<a href="<?php echo esc_url( $it['url'] ); ?>" class="<?php echo $it['here'] ? 'ckdd-on' : ''; ?>"<?php echo $it['here'] ? ' aria-current="page"' : ''; ?>>
					<?php echo esc_html( $it['label'] ); ?>
					<?php if ( $ckdd_live && home_url( 'truc-tiep/' ) === $it['url'] ) : ?><span class="ckdd-nav-count" data-live-count><?php echo count( $ckdd_live ); ?></span><?php endif; ?>
				</a>
			<?php endforeach; ?>
		</nav>
		<div class="ckdd-hdr-r">
			<button class="ckdd-hdr-search" type="button" data-open-search aria-label="Tìm trận đấu"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></button>
			<?php echo ckdd_member_button(); ?>
		</div>
	</div>

</header>
<nav class="ckdd-tabbar" aria-label="Điều hướng nhanh">
	<?php foreach ( $ckdd_bar as [ $label, $url, $path ] ) : $on = ckdd_menu_here( $url ); ?>
		<a href="<?php echo esc_url( $url ); ?>" class="<?php echo $on ? 'ckdd-on' : ''; ?>">
			<svg viewBox="0 0 24 24"><?php echo $path; ?></svg>
			<span><?php echo esc_html( $label ); ?></span>
			<?php if ( $ckdd_live && 'Trực tiếp' === $label ) : ?><i class="ckdd-tabbar-dot"></i><?php endif; ?>
		</a>
	<?php endforeach; ?>
</nav>
<main class="ckdd-main" id="main">
