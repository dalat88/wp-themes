<?php
defined( 'ABSPATH' ) || exit;
add_action( 'get_footer', static function () {
    if ( is_front_page() && is_page() && ! ckar_ctx()['id'] ) {
        $page = get_queried_object();
        if ( $page && trim( $page->post_content ) !== '' ) {
            echo '<section class="ckar-wrap ckar-page-copy"><div class="ckar-card ckar-prose">' . apply_filters( 'the_content', $page->post_content ) . '</div></section>';
        }
    } else {
        ckar_page_content_block();
    }
} );
$ckar_view  = get_query_var( 'ckar_view' );
$ckar_live  = ckar_live_matches();
$ckar_bar = ckar_tabbar_items();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'ckar-' . ( $ckar_view ?: ( is_front_page() ? 'home' : 'page' ) ) ); ?>>
<?php wp_body_open(); ?>
<div class="ckar-bg-glow" aria-hidden="true"></div>
<div id="ckar-top"></div>
<header class="ckar-hdr">
	<div class="ckar-wrap ckar-hdr-in">
		<a class="ckar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( ckar_brand() ); ?>"><?php echo ckar_logo_svg(); ?></a>
		<nav class="ckar-nav" aria-label="Chính">
			<?php foreach ( ckar_menu( 'main' ) as $it ) : ?>
				<a href="<?php echo esc_url( $it['url'] ); ?>" class="<?php echo $it['here'] ? 'ckar-on' : ''; ?>"<?php echo $it['here'] ? ' aria-current="page"' : ''; ?>>
					<?php echo esc_html( $it['label'] ); ?>
					<?php if ( $ckar_live && home_url( 'truc-tiep/' ) === $it['url'] ) : ?><span class="ckar-nav-count" data-live-count><?php echo count( $ckar_live ); ?></span><?php endif; ?>
				</a>
			<?php endforeach; ?>
		</nav>
		<div class="ckar-hdr-r">
			<button class="ckar-hdr-search" type="button" data-open-search aria-label="Tìm trận đấu"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></button>
			<?php echo ckar_member_button(); ?>
		</div>
	</div>
	<?php if ( $ckar_live ) : ?>
	<div class="ckar-ticker" aria-label="Tỉ số trực tiếp">
		<div class="ckar-ticker-label"><i class="ckar-dot"></i>LIVE</div>
		<div class="ckar-ticker-track"><div class="ckar-ticker-run">
			<?php for ( $rep = 0; $rep < 2; $rep++ ) : foreach ( array_slice( $ckar_live, 0, 24 ) as $m ) : ?>
				<a class="ckar-tk" href="<?php echo esc_url( ckar_url_match( $m ) ); ?>" data-mid="<?php echo (int) $m['id']; ?>" <?php echo $rep ? 'aria-hidden="true" tabindex="-1"' : ''; ?>>
					<?php echo ckar_img( $m['home']['logo'], $m['home']['name'], 'ckar-tl', 16 ); ?>
					<span class="ckar-tk-n"><?php echo esc_html( $m['home']['name'] ); ?></span>
					<b class="ckar-tk-s"><span data-sh><?php echo esc_html( $m['gh'] ); ?></span>-<span data-sa><?php echo esc_html( $m['ga'] ); ?></span></b>
					<span class="ckar-tk-n"><?php echo esc_html( $m['away']['name'] ); ?></span>
					<?php echo ckar_img( $m['away']['logo'], $m['away']['name'], 'ckar-tl', 16 ); ?>
					<em data-st><?php echo esc_html( ckar_status_text( $m ) ); ?></em>
				</a>
			<?php endforeach; endfor; ?>
		</div></div>
	</div>
	<?php endif; ?>
</header>
<nav class="ckar-tabbar" aria-label="Điều hướng nhanh">
	<?php foreach ( $ckar_bar as [ $label, $url, $path ] ) : $on = ckar_menu_here( $url ); ?>
		<a href="<?php echo esc_url( $url ); ?>" class="<?php echo $on ? 'ckar-on' : ''; ?>">
			<svg viewBox="0 0 24 24"><?php echo $path; ?></svg>
			<span><?php echo esc_html( $label ); ?></span>
			<?php if ( $ckar_live && 'Trực tiếp' === $label ) : ?><i class="ckar-tabbar-dot"></i><?php endif; ?>
		</a>
	<?php endforeach; ?>
</nav>
<main class="ckar-main" id="main">
