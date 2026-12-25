<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function dvs_cached_fragment( string $name, callable $build ): string {
	static $memo = array();
	if ( isset( $memo[ $name ] ) ) {
		return $memo[ $name ];
	}
	$key = 'dvs_frag_' . $name . '_' . substr( md5( dvs_live_sig() . dvs_layout_version() . dvs_style() ), 0, 12 );
	$hit = get_transient( $key );
	if ( is_string( $hit ) ) {
		return $memo[ $name ] = $hit;
	}
	$html = (string) $build();
	set_transient( $key, $html, in_array( 'live', dvs_region_phases(), true ) ? 30 : 120 );
	return $memo[ $name ] = $html;
}

function dvs_layout_version(): string {
	return (string) get_option( 'dvs_layout_ver', '0' );
}

function dvs_layout_bump(): void {
	update_option( 'dvs_layout_ver', (string) microtime( true ), true );
}

add_action(
	'updated_option',
	static function ( string $name ): void {
		if ( 'sidebars_widgets' === $name || 'dvs_options' === $name || str_starts_with( $name, 'widget_' ) || str_starts_with( $name, 'theme_mods_' ) ) {
			dvs_layout_bump();
		}
	}
);
add_action( 'wp_update_nav_menu', 'dvs_layout_bump' );
