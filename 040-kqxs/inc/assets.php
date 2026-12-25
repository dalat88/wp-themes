<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function kqx_hex( string $v, string $fallback ): string {
	return preg_match( '/^#[0-9a-f]{6}$/i', $v ) ? strtolower( $v ) : $fallback;
}

function kqx_design_css(): string {
	$main   = kqx_hex( (string) kqx_option( 'color' ), KQX_COLOR_MAIN );
	$accent = kqx_hex( (string) kqx_option( 'accent' ), KQX_COLOR_ACCENT );
	$light  = array();
	$dark   = array();
	if ( KQX_COLOR_MAIN !== $main ) {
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
	if ( KQX_COLOR_ACCENT !== $accent ) {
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

function kqx_design_file_url(): string {
	$css = kqx_design_css();
	if ( '' === $css ) {
		return '';
	}
	$up   = wp_get_upload_dir();
	$dir  = $up['basedir'] . '/kqxs';
	$file = $dir . '/design.css';
	if ( ! is_file( $file ) || (string) file_get_contents( $file ) !== $css ) {
		wp_mkdir_p( $dir );
		if ( false === file_put_contents( $file, $css, LOCK_EX ) ) {
			return '';
		}
	}
	return set_url_scheme( $up['baseurl'] . '/kqxs/design.css?v=' . substr( hash( 'sha256', $css ), 0, 12 ) );
}
add_action( 'update_option_kqx_options', 'kqx_design_file_url' );

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		$last = 'generate-style';
		foreach ( KQX_SHEETS as $sheet ) {
			wp_enqueue_style( 'kqx-' . $sheet, KQX_URI . 'assets/css/' . $sheet . '.css', array( $last ), null );
			$last = 'kqx-' . $sheet;
		}
		$design = kqx_design_file_url();
		if ( '' !== $design ) {
			wp_enqueue_style( 'kqx-design', $design, array( $last ), null );
		}
		wp_enqueue_script( 'kqx-theme-mode', KQX_URI . 'assets/js/theme-mode.js', array(), null, false );
		wp_enqueue_script( 'kqx-app', KQX_URI . 'assets/js/app.js', array(), null, array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_localize_script(
			'kqx-app',
			'KQX',
			array(
				'rest'    => esc_url_raw( rest_url( 'kqxs/v1/' ) ),
				'today'   => kqx_today(),
				'sig'     => kqx_live_sig(),
				'windows' => array_map( static fn( $r ) => array( $r['start'], $r['end'] ), kqx_regions() ),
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
		echo '<link rel="preload" href="' . esc_url( KQX_URI . 'assets/fonts/' . KQX_PRELOAD ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	},
	2
);
