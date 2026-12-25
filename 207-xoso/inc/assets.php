<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function xs_hex( string $v, string $fallback ): string {
	return preg_match( '/^#[0-9a-f]{6}$/i', $v ) ? strtolower( $v ) : $fallback;
}

function xs_design_css(): string {
	$main   = xs_hex( (string) xs_option( 'color' ), XS_COLOR_MAIN );
	$accent = xs_hex( (string) xs_option( 'accent' ), XS_COLOR_ACCENT );
	$light  = array();
	$dark   = array();
	if ( XS_COLOR_MAIN !== $main ) {
		$light += array(
			'--red'    => $main,
			'--red-2'  => "color-mix(in srgb, $main 78%, #000)",
			'--red-bg' => "color-mix(in srgb, $main 7%, #fff)",
		);
		$dark  += array(
			'--red'    => "color-mix(in srgb, $main 70%, #fff)",
			'--red-2'  => "color-mix(in srgb, $main 50%, #fff)",
			'--red-bg' => "color-mix(in srgb, $main 14%, transparent)",
		);
	}
	if ( XS_COLOR_ACCENT !== $accent ) {
		$light += array(
			'--yellow'     => $accent,
			'--yellow-ink' => "color-mix(in srgb, $accent 55%, #000)",
			'--yellow-bg'  => "color-mix(in srgb, $accent 12%, #fff)",
			'--hl'         => "color-mix(in srgb, $accent 45%, #fff)",
		);
		$dark  += array(
			'--yellow'     => $accent,
			'--yellow-ink' => $accent,
			'--yellow-bg'  => "color-mix(in srgb, $accent 9%, transparent)",
			'--hl'         => "color-mix(in srgb, $accent 28%, transparent)",
		);
	}
	if ( ! $light ) {
		return '';
	}
	$block = static function ( string $selector, array $vars ): string {
		$lines = '';
		foreach ( $vars as $k => $v ) {
			$lines .= "  $k: $v;\n";
		}
		return "$selector {\n$lines}\n";
	};
	return $block( ":root,\n:root[data-theme=\"light\"]", $light ) . "\n" . $block( ':root[data-theme="dark"]', $dark );
}

function xs_design_file_url(): string {
	$css = xs_design_css();
	if ( '' === $css ) {
		return '';
	}
	$up   = wp_get_upload_dir();
	$dir  = $up['basedir'] . '/xoso';
	$file = $dir . '/design.css';
	if ( ! is_file( $file ) || (string) file_get_contents( $file ) !== $css ) {
		wp_mkdir_p( $dir );
		if ( false === file_put_contents( $file, $css, LOCK_EX ) ) {
			return '';
		}
	}
	return set_url_scheme( $up['baseurl'] . '/xoso/design.css?v=' . substr( hash( 'sha256', $css ), 0, 12 ) );
}
add_action( 'update_option_xs_options', 'xs_design_file_url' );

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		$last = 'generate-style';
		foreach ( XS_SHEETS as $sheet ) {
			wp_enqueue_style( 'xs-' . $sheet, XS_URI . 'assets/css/' . $sheet . '.css', array( $last ), null );
			$last = 'xs-' . $sheet;
		}
		$design = xs_design_file_url();
		if ( '' !== $design ) {
			wp_enqueue_style( 'xs-design', $design, array( $last ), null );
		}
		wp_enqueue_script( 'xs-theme-mode', XS_URI . 'assets/js/theme-mode.js', array(), null, false );
		wp_enqueue_script( 'xs-app', XS_URI . 'assets/js/app.js', array(), null, array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_localize_script(
			'xs-app',
			'XS',
			array(
				'rest'    => esc_url_raw( rest_url( 'xoso/v1/' ) ),
				'today'   => xs_today(),
				'sig'     => xs_live_sig(),
				'windows' => array_map( static fn( $r ) => array( $r['start'], $r['end'] ), xs_regions() ),
			)
		);
		foreach ( array( 'generate-menu', 'generate-dropdown-click', 'generate-navigation-search', 'generate-back-to-top' ) as $handle ) {
			wp_dequeue_script( $handle );
		}
		wp_dequeue_style( 'generate-child' );
	},
	20
);
add_action(
	'wp_enqueue_scripts',
	static function (): void {
		remove_action( 'wp_enqueue_scripts', 'generate_enqueue_dynamic_css', 50 );
	},
	1
);

add_action(
	'wp_head',
	static function (): void {
		echo '<link rel="preload" href="' . esc_url( XS_URI . 'assets/fonts/' . XS_PRELOAD ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	},
	2
);
