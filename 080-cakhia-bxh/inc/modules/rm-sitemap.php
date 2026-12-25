<?php
defined( 'ABSPATH' ) || exit;

use RankMath\Sitemap\Providers\Provider;
use RankMath\Sitemap\Router;

class CKBX_RM_Sitemap implements Provider {

	const TYPES = [ 'tran-dau', 'giai-dau' ];

	public function handles_type( $type ) {
		return in_array( $type, self::TYPES, true );
	}

	public function get_index_links( $max_entries ) {
		$out = [];
		foreach ( self::TYPES as $t ) {
			$n = count( $this->urls( $t ) );
			for ( $p = 1; $p <= max( 1, (int) ceil( $n / $max_entries ) ); $p++ ) {
				$out[] = [ 'loc' => Router::get_base_url( $t . '-sitemap' . ( $p > 1 ? $p : '' ) . '.xml' ), 'lastmod' => gmdate( 'c' ) ];
			}
		}
		return $out;
	}

	public function get_sitemap_links( $type, $max_entries, $current_page ) {
		$urls = array_slice( $this->urls( $type ), ( max( 1, (int) $current_page ) - 1 ) * $max_entries, $max_entries );
		return array_map( function ( $u ) { return [ 'loc' => $u[0], 'mod' => gmdate( 'c', $u[1] ) ]; }, $urls );
	}

	private function urls( $type ) {
		static $memo = [];
		if ( isset( $memo[ $type ] ) ) {
			return $memo[ $type ];
		}
		$out = [];
		$now = time();
		if ( 'tran-dau' === $type ) {
			$list = ckbx_all_matches();
			$top  = ckbx_top_league_ids();
			foreach ( ckbx_date_range( -3, -1 ) as $d ) {
				foreach ( ckbx_fx_index( $d ) as $id => $x ) {
					if ( in_array( $x[2], $top, true ) && ! isset( $list[ $id ] ) ) {
						$m = ckbx_fixtures_on( $d )[ $id ] ?? null;
						if ( $m ) {
							$list[ $id ] = $m;
						}
					}
				}
			}
			uasort( $list, function ( $a, $b ) { return $b['ts'] <=> $a['ts']; } );
			foreach ( $list as $m ) {
				$out[ ckbx_url_match( $m ) ] = [ ckbx_url_match( $m ), min( $now, $m['ts'] + 3 * HOUR_IN_SECONDS ) ];
			}
		} else {
			$seen = [];
			foreach ( array_merge( ckbx_top_league_ids(), array_map( function ( $m ) { return $m['league']['id']; }, ckbx_all_matches() ) ) as $lid ) {
				if ( isset( $seen[ $lid ] ) || ! ( $l = ckbx_league( $lid ) ) ) {
					continue;
				}
				$seen[ $lid ]                 = 1;
				$out[ ckbx_url_league( $l ) ]   = [ ckbx_url_league( $l ), $now ];
				if ( ckbx_has_standings( $l ) ) {
					$out[ ckbx_url_standings( $l ) ] = [ ckbx_url_standings( $l ), $now ];
				}
			}
		}
		return $memo[ $type ] = array_values( $out );
	}
}
