<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

class DVS_Sitemap_Provider extends WP_Sitemaps_Provider {

	private const PER_PAGE = 2000;

	public function __construct() {
		$this->name        = 'doveso';
		$this->object_type = 'doveso';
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
		$today = dvs_today();
		switch ( $subtype ) {
			case 'trang':
				$out[] = array( dvs_url(), $today );
				$out[] = array( dvs_url( 'quay-thu-xo-so' ), '' );
				$out[] = array( dvs_url( 'lich-mo-thuong' ), '' );
				$out[] = array( dvs_url( 'do-ve-so' ), '' );
				$out[] = array( dvs_url( 'in-ve-so' ), '' );
				$out[] = array( dvs_url( 'so-mo' ), '' );
				$out[] = array( dvs_url( 'so-ket-qua' ), $today );
				$out[] = array( dvs_url_vietlott(), $today );
				$out[] = array( dvs_url_stats(), $today );
				foreach ( dvs_regions() as $id => $r ) {
					$out[] = array( dvs_url_region( $id ), dvs_region_latest_date( $id ) );
					foreach ( array_keys( dvs_weekdays() ) as $wd ) {
						$out[] = array( dvs_url_region_weekday( $id, $wd ), '' );
					}
				}
				foreach ( array_keys( dvs_provinces() ) as $slug ) {
					$out[] = array( dvs_url_province( $slug ), '' );
				}
				foreach ( array_keys( dvs_vl_games() ) as $game ) {
					$out[] = array( dvs_url_vietlott( $game ), $today );
				}
				foreach ( array_keys( dvs_stat_types() ) as $type ) {
					foreach ( dvs_stat_targets() as $target ) {
						$out[] = array( dvs_url_stats( $type, $target ), '' );
					}
				}
				break;

			case 'ngay':
				$dates = array();
				foreach ( array_keys( dvs_regions() ) as $id ) {
					foreach ( dvs_region_draws( $id ) as $d ) {
						if ( dvs_draw_complete( $d ) ) {
							$out[]             = array( dvs_url_region_date( $id, $d['d'] ), $d['d'] );
							$dates[ $d['d'] ] = true;
						}
					}
				}
				krsort( $dates );
				foreach ( array_keys( $dates ) as $date ) {
					$out[] = array( dvs_url_date( $date ), $date );
				}
				break;

			case 'dai':
				foreach ( dvs_provinces() as $slug => $p ) {
					if ( 'mb' === $p['region'] ) {
						continue;
					}
					foreach ( dvs_province_draws( $slug ) as $d ) {
						$out[] = array( dvs_url_province( $slug, $d['d'] ), $d['d'] );
					}
				}
				break;

			case 'vietlott':
				foreach ( array_keys( dvs_vl_games() ) as $game ) {
					foreach ( array_unique( array_column( dvs_vl_draws( $game ), 'd' ) ) as $date ) {
						$out[] = array( dvs_url_vietlott( $game, $date ), $date );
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
