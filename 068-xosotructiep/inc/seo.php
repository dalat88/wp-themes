<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function xtt_seo_set( array $data ): void {
	$GLOBALS['xtt_seo'] = array_merge( $GLOBALS['xtt_seo'] ?? array(), $data );
}

function xtt_seo( string $key, $default = '' ) {
	return $GLOBALS['xtt_seo'][ $key ] ?? $default;
}

add_action(
	'wp',
	static function (): void {
		if ( ! xtt_route() && ! is_404() && ! ( is_front_page() && xtt_option( 'home' ) ) ) {
			return;
		}
		remove_action( 'wp_head', 'rel_canonical' );
		remove_action( 'wp_head', 'wp_shortlink_wp_head' );
		remove_action( 'wp_head', 'kqxs_seo_print_meta_description', 30 );
		remove_all_actions( 'rank_math/head' );
		add_filter( 'wpseo_frontend_presenters', '__return_empty_array' );
		add_filter( 'aioseo_disable', '__return_true' );
		add_filter( 'pre_get_document_title', 'xtt_document_title', 999 );
		if ( ! has_action( 'wp_head', '_wp_render_title_tag' ) ) {
			add_action( 'wp_head', static fn() => print( '<title>' . esc_html( wp_get_document_title() ) . "</title>\n" ), 1 );
		}
		add_action( 'wp_head', 'xtt_print_head', 1 );
		add_filter( 'wp_robots', 'xtt_robots', 999 );
		if ( ! has_action( 'wp_head', 'wp_robots' ) ) {
			add_action( 'wp_head', 'wp_robots', 1 );
		}
	},
	20
);

function xtt_document_title(): string {
	$title = (string) xtt_seo( 'title' );
	return '' !== $title ? $title . ' | ' . get_bloginfo( 'name' ) : get_bloginfo( 'name' );
}

function xtt_robots( array $robots ): array {
	if ( ! get_option( 'blog_public' ) ) {
		return array( 'noindex' => true, 'nofollow' => true );
	}
	if ( ! empty( $robots['noindex'] ) ) {
		unset( $robots['index'] );
		return $robots;
	}
	if ( (bool) xtt_seo( 'noindex', false ) || is_404() ) {
		return array(
			'noindex' => true,
			'follow'  => true,
		);
	}
	return array(
		'index'             => true,
		'follow'            => true,
		'max-image-preview' => 'large',
	);
}

function xtt_print_head(): void {
	$desc      = (string) xtt_seo( 'desc' );
	$canonical = (string) xtt_seo( 'canonical' );
	$title     = (string) xtt_seo( 'title' );
	$noindex   = (bool) xtt_seo( 'noindex', false ) || is_404();

	if ( '' !== $desc ) {
		echo '<meta name="description" content="' . esc_attr( xtt_trim( $desc, 165 ) ) . '">' . "\n";
	}
	if ( '' !== $canonical && ! $noindex ) {
		echo '<link rel="canonical" href="' . esc_url( $canonical ) . '">' . "\n";
	}
	echo '<meta property="og:locale" content="vi_VN">' . "\n";
	echo '<meta property="og:type" content="website">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( '' !== $desc ) {
		echo '<meta property="og:description" content="' . esc_attr( xtt_trim( $desc, 200 ) ) . '">' . "\n";
	}
	if ( '' !== $canonical ) {
		echo '<meta property="og:url" content="' . esc_url( $canonical ) . '">' . "\n";
	}
	$image = (string) xtt_option( 'og_image' );
	$image = '' !== $image ? array( 'url' => $image, 'width' => '', 'height' => '', 'type' => '', 'alt' => $title ) : array();
	xtt_share_tags( $title, xtt_trim( $desc, 200 ), $image );

	$graph = array(
		array(
			'@type'      => 'WebSite',
			'@id'        => xtt_url() . '#website',
			'url'        => xtt_url(),
			'name'       => get_bloginfo( 'name' ),
			'inLanguage' => 'vi-VN',
		),
		array(
			'@type'       => 'WebPage',
			'@id'         => ( '' !== $canonical ? $canonical : xtt_url() ) . '#webpage',
			'url'         => '' !== $canonical ? $canonical : xtt_url(),
			'name'        => $title,
			'description' => xtt_trim( $desc, 300 ),
			'isPartOf'    => array( '@id' => xtt_url() . '#website' ),
			'inLanguage'  => 'vi-VN',
		),
	);
	if ( '' !== (string) xtt_seo( 'date' ) ) {
		$graph[1]['datePublished'] = xtt_seo( 'date' ) . 'T' . ( xtt_regions()[ (string) xtt_seo( 'region', 'mb' ) ]['end'] ?? '18:35' ) . ':00+07:00';
	}
	$crumbs = $GLOBALS['xtt_crumbs'] ?? array();
	if ( count( $crumbs ) > 1 ) {
		$list = array();
		foreach ( $crumbs as $i => [ $label, $url ] ) {
			$item = array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => $label,
			);
			$link = '' !== $url ? $url : $canonical;
			if ( '' !== $link ) {
				$item['item'] = $link;
			}
			$list[] = $item;
		}
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $list,
		);
	}
	echo '<script type="application/ld+json">' . wp_json_encode(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		),
		JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP
	) . '</script>' . "\n";
}

function xtt_trim( string $text, int $max ): string {
	$text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $text ) ) );
	if ( mb_strlen( $text ) <= $max ) {
		return $text;
	}
	$cut = mb_substr( $text, 0, $max - 1 );
	$sp  = mb_strrpos( $cut, ' ' );
	return rtrim( false !== $sp && $sp > $max * 0.6 ? mb_substr( $cut, 0, $sp ) : $cut, ' ,.;:–-' ) . '…';
}

add_action(
	'init',
	static function (): void {
		if ( ! class_exists( 'WP_Sitemaps_Provider' ) ) {
			return;
		}
		require_once XTT_DIR . 'inc/modules/seo/sitemap-provider.php';
		wp_register_sitemap_provider( 'xosotructiep', new XTT_Sitemap_Provider() );
	}
);

add_filter(
	'rank_math/sitemap/providers',
	static function ( array $providers ): array {
		require_once ABSPATH . WPINC . '/sitemaps/class-wp-sitemaps-provider.php';
		require_once XTT_DIR . 'inc/modules/seo/sitemap-provider.php';
		require_once XTT_DIR . 'inc/modules/seo/sitemap-rankmath.php';
		$providers[] = new XTT_RM_Sitemap( new XTT_Sitemap_Provider() );
		return $providers;
	}
);

add_filter(
	'wp_sitemaps_posts_query_args',
	static function ( array $args, string $post_type ): array {
		if ( 'page' === $post_type && xtt_option( 'home' ) ) {
			$args['post__not_in'] = array_merge( (array) ( $args['post__not_in'] ?? array() ), array( (int) get_option( 'page_on_front' ) ) );
		}
		return $args;
	},
	10,
	2
);

add_action(
	'template_redirect',
	static function (): void {
		if ( ( defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) ) && '/sitemap.xml' === wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH ) ) {
			wp_safe_redirect( home_url( '/sitemap_index.xml' ), 301 );
			exit;
		}
	},
	0
);

add_action(
	'wp_head',
	static function (): void {
		if ( defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) {
			return;
		}
		// Ordinary WordPress pages already have a canonical link and a description.
		if ( is_page() && ! xtt_is_news() && ! has_action( 'wp_head', 'xtt_print_head' ) && ! is_404() ) {
			$title = wp_get_document_title();
			$url   = get_permalink( get_queried_object_id() );
			$desc  = xtt_trim( wp_strip_all_tags( get_the_excerpt( get_queried_object_id() ) ), 165 );
			if ( ! $url || post_password_required() ) {
				return;
			}
			foreach ( array(
				'og:type'        => 'website',
				'og:site_name'   => get_bloginfo( 'name' ),
				'og:title'       => $title,
				'og:url'         => $url,
				'og:description' => $desc,
			) as $key => $value ) {
				if ( '' !== $value ) {
					printf( '<meta property="%s" content="%s">' . "\n", $key, esc_attr( $value ) );
				}
			}
			xtt_share_tags( $title, $desc );
			xtt_public_page_schema( 'WebPage', $title, $url );
			return;
		}
		if ( ! xtt_is_news() ) {
			return;
		}
		$post  = is_singular() ? get_queried_object() : null;
		$title = wp_get_document_title();
		$desc  = xtt_trim( wp_strip_all_tags( $post ? get_the_excerpt( $post ) : ( is_category() || is_tag() ? term_description() : get_bloginfo( 'description' ) ) ), 165 );
		$url   = $post ? (string) get_permalink( $post ) : ( is_category() || is_tag() ? ( is_paged() ? get_pagenum_link( (int) get_query_var( 'paged' ), false ) : (string) get_term_link( get_queried_object() ) ) : '' );
		$meta  = array(
			array( 'name', 'description', $desc ),
			array( 'property', 'og:locale', 'vi_VN' ),
			array( 'property', 'og:type', $post ? 'article' : 'website' ),
			array( 'property', 'og:site_name', get_bloginfo( 'name' ) ),
			array( 'property', 'og:title', $title ),
			array( 'property', 'og:description', $desc ),
			array( 'property', 'og:url', $url ),
			array( 'property', 'article:published_time', $post ? get_the_date( DATE_ATOM, $post ) : '' ),
			array( 'property', 'article:modified_time', $post ? get_the_modified_date( DATE_ATOM, $post ) : '' ),
		);
		foreach ( $meta as [$kind, $name, $value] ) {
			if ( '' !== $value ) {
				printf( '<meta %s="%s" content="%s">' . "\n", $kind, $name, esc_attr( $value ) );
			}
		}
		xtt_share_tags( $title, $desc );
		if ( ! $post ) {
			if ( '' !== $url ) {
				xtt_public_page_schema( 'CollectionPage', $title, $url );
				echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
			}
			return;
		}
		$image = xtt_share_image();
		$brand = array(
			'@type' => 'Organization',
			'name'  => get_bloginfo( 'name' ),
			'logo'  => array(
				'@type' => 'ImageObject',
				'url'   => xtt_theme_file_url( 'assets/img/favicon-512.png' ),
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode(
			array(
				'@context'         => 'https://schema.org',
				'@type'            => 'Article',
				'headline'         => wp_strip_all_tags( get_the_title( $post ) ),
				'description'      => $desc,
				'image'            => array(
					'@type'  => 'ImageObject',
					'url'    => $image['url'],
					'width'  => $image['width'],
					'height' => $image['height'],
				),
				'datePublished'    => get_the_date( DATE_ATOM, $post ),
				'dateModified'     => get_the_modified_date( DATE_ATOM, $post ),
				'author'           => $brand,
				'publisher'        => $brand,
				'mainEntityOfPage' => $url,
				'inLanguage'       => 'vi-VN',
			),
			JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP
		) . "</script>\n";
	},
	2
);

function xtt_public_page_schema( string $type, string $title, string $url ): void {
	$node = array(
		'@context'   => 'https://schema.org',
		'@type'      => $type,
		'name'       => $title,
		'url'        => $url,
		'inLanguage' => get_bloginfo( 'language' ),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $node, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ) . '</script>' . "\n";
}
