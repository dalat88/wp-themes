<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function kqx_cached_fragment( string $name, callable $build ): string {
	static $memo = array();
	if ( isset( $memo[ $name ] ) ) {
		return $memo[ $name ];
	}
	$key = 'kqx_frag_' . $name . '_' . substr( md5( kqx_live_sig() . kqx_layout_version() . kqx_style() ), 0, 12 );
	$hit = get_transient( $key );
	if ( is_string( $hit ) ) {
		return $memo[ $name ] = $hit;
	}
	$html = (string) $build();
	set_transient( $key, $html, in_array( 'live', kqx_region_phases(), true ) ? 30 : 120 );
	return $memo[ $name ] = $html;
}

function kqx_layout_version(): string {
	return (string) get_option( 'kqx_layout_ver', '0' );
}

function kqx_layout_bump(): void {
	update_option( 'kqx_layout_ver', (string) microtime( true ), true );
}

add_action(
	'updated_option',
	static function ( string $name ): void {
		if ( 'sidebars_widgets' === $name || 'kqx_options' === $name || str_starts_with( $name, 'widget_' ) || str_starts_with( $name, 'theme_mods_' ) ) {
			kqx_layout_bump();
		}
	}
);
add_action( 'wp_update_nav_menu', 'kqx_layout_bump' );
