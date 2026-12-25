<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

class SMN_Sitemap_Provider extends WP_Sitemaps_Provider {

	private const PER_PAGE = 2000;

	public function __construct() {
		$this->name        = 'xsmn';
		$this->object_type = 'xsmn';
	}

	public function get_object_subtypes(): array {
		return array(
			'trang'    => (object) array( 'name' => 'trang' ),
			'ngay'     => (object) array( 'name' => 'ngay' ),
			'dai'      => (object) array( 'name' => 'dai' ),
			'vietlott' => (object) array( 'name' => 'vietlott' ),
		);
	}

	public function urls( string $subtype ): array {
		static $memo = array();
		if ( isset( $memo[ $subtype ] ) ) {
			return $memo[ $subtype ];
		}
		$out   = array();
		$today = smn_today();
		switch ( $subtype ) {
			case 'trang':
				$out[] = array( smn_url(), $today );
				$out[] = array( smn_url( 'quay-thu-xo-so' ), '' );
				$out[] = array( smn_url( 'lich-mo-thuong' ), '' );
				$out[] = array( smn_url( 'do-ve-so' ), '' );
				$out[] = array( smn_url( 'in-ve-so' ), '' );
				$out[] = array( smn_url( 'so-mo' ), '' );
				$out[] = array( smn_url( 'so-ket-qua' ), $today );
				$out[] = array( smn_url_vietlott(), $today );
				$out[] = array( smn_url_stats(), $today );
				foreach ( smn_regions() as $id => $r ) {
					$out[] = array( smn_url_region( $id ), smn_region_latest_date( $id ) );
					foreach ( array_keys( smn_weekdays() ) as $wd ) {
						$out[] = array( smn_url_region_weekday( $id, $wd ), '' );
					}
				}
				foreach ( array_keys( smn_provinces() ) as $slug ) {
					$out[] = array( smn_url_province( $slug ), '' );
				}
				foreach ( array_keys( smn_vl_games() ) as $game ) {
					$out[] = array( smn_url_vietlott( $game ), $today );
				}
				foreach ( array_keys( smn_stat_types() ) as $type ) {
					foreach ( smn_stat_targets() as $target ) {
						$out[] = array( smn_url_stats( $type, $target ), '' );
					}
				}
				break;

			case 'ngay':
				$dates = array();
				foreach ( array_keys( smn_regions() ) as $id ) {
					foreach ( smn_region_draws( $id ) as $d ) {
						if ( smn_draw_complete( $d ) ) {
							$out[]             = array( smn_url_region_date( $id, $d['d'] ), $d['d'] );
							$dates[ $d['d'] ] = true;
						}
					}
				}
				krsort( $dates );
				foreach ( array_keys( $dates ) as $date ) {
					$out[] = array( smn_url_date( $date ), $date );
				}
				break;

			case 'dai':
				foreach ( smn_provinces() as $slug => $p ) {
					if ( 'mb' === $p['region'] ) {
						continue;
					}
					foreach ( smn_province_draws( $slug ) as $d ) {
						$out[] = array( smn_url_province( $slug, $d['d'] ), $d['d'] );
					}
				}
				break;

			case 'vietlott':
				foreach ( array_keys( smn_vl_games() ) as $game ) {
					foreach ( array_unique( array_column( smn_vl_draws( $game ), 'd' ) ) as $date ) {
						$out[] = array( smn_url_vietlott( $game, $date ), $date );
					}
				}
				break;
		}
		return $memo[ $subtype ] = $out;
	}

	public function get_url_list( $page_num, $object_subtype = '' ): array {
		$list = array();
		foreach ( array_slice( $this->urls( (string) $object_subtype ), ( max( 1, (int) $page_num ) - 1 ) * self::PER_PAGE, self::PER_PAGE ) as [ $loc, $lastmod ] ) {
			$entry = array( 'loc' => $loc );
			if ( '' !== $lastmod ) {
				$entry['lastmod'] = $lastmod;
			}
			$list[] = $entry;
		}
		return $list;
	}

	public function get_max_num_pages( $object_subtype = '' ): int {
		return max( 1, (int) ceil( count( $this->urls( (string) $object_subtype ) ) / self::PER_PAGE ) );
	}
}
