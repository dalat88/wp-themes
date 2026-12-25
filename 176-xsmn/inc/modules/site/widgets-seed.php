<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

function smn_seed_widgets(): void {
	if ( get_option( 'smn_widgets_seeded' ) ) {
		return;
	}
	$sidebars = wp_get_sidebars_widgets();
	foreach ( array( 'smn-left', 'smn-right' ) as $area ) {
		if ( ! empty( $sidebars[ $area ] ) ) {
			continue;
		}
		$sidebars[ $area ] = array();
		foreach ( smn_box_catalog() as $id => $c ) {
			if ( $c[3] !== $area ) {
				continue;
			}
			$opt = get_option( 'widget_' . $id, array() );
			$opt = is_array( $opt ) ? $opt : array();
			$n   = max( 1, ...array_map( 'intval', array_keys( array_filter( $opt, 'is_array' ) ) ?: array( 1 ) ) ) + 1;
			$ins = array( 'title' => $c[2] );
			foreach ( $c[4] as $name => $f ) {
				$ins[ $name ] = $f[2];
			}
			if ( 'smn_provinces' === $id ) {
				foreach ( array( 'mb', 'mt', 'mn' ) as $r ) {
					$opt[ $n ]           = array( 'title' => 'Đài ' . smn_t_region( $r ), 'region' => $r );
					$sidebars[ $area ][] = $id . '-' . $n;
					++$n;
				}
			} else {
				$opt[ $n ]           = $ins;
				$sidebars[ $area ][] = $id . '-' . $n;
			}
			$opt['_multiwidget'] = 1;
			update_option( 'widget_' . $id, $opt );
		}
	}
	wp_set_sidebars_widgets( $sidebars );
	update_option( 'smn_widgets_seeded', 1, true );
}
