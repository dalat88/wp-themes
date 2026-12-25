<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

class TKX_Sitemap_Provider extends WP_Sitemaps_Provider {

	private const PER_PAGE = 2000;

	public function __construct() {
		$this->name        = 'thongkexoso';
		$this->object_type = 'thongkexoso';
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
		$today = tkx_today();
		switch ( $subtype ) {
			case 'trang':
				$out[] = array( tkx_url(), $today );
				$out[] = array( tkx_url( 'quay-thu-xo-so' ), '' );
				$out[] = array( tkx_url( 'lich-mo-thuong' ), '' );
				$out[] = array( tkx_url( 'do-ve-so' ), '' );
				$out[] = array( tkx_url( 'in-ve-so' ), '' );
				$out[] = array( tkx_url( 'so-mo' ), '' );
				$out[] = array( tkx_url( 'so-ket-qua' ), $today );
				$out[] = array( tkx_url_vietlott(), $today );
				$out[] = array( tkx_url_stats(), $today );
				foreach ( tkx_regions() as $id => $r ) {
					$out[] = array( tkx_url_region( $id ), tkx_region_latest_date( $id ) );
					foreach ( array_keys( tkx_weekdays() ) as $wd ) {
						$out[] = array( tkx_url_region_weekday( $id, $wd ), '' );
					}
				}
				foreach ( array_keys( tkx_provinces() ) as $slug ) {
					$out[] = array( tkx_url_province( $slug ), '' );
				}
				foreach ( array_keys( tkx_vl_games() ) as $game ) {
					$out[] = array( tkx_url_vietlott( $game ), $today );
				}
				foreach ( array_keys( tkx_stat_types() ) as $type ) {
					foreach ( tkx_stat_targets() as $target ) {
						$out[] = array( tkx_url_stats( $type, $target ), '' );
					}
				}
				break;

			case 'ngay':
				$dates = array();
				foreach ( array_keys( tkx_regions() ) as $id ) {
					foreach ( tkx_region_draws( $id ) as $d ) {
						if ( tkx_draw_complete( $d ) ) {
							$out[]             = array( tkx_url_region_date( $id, $d['d'] ), $d['d'] );
							$dates[ $d['d'] ] = true;
						}
					}
				}
				krsort( $dates );
				foreach ( array_keys( $dates ) as $date ) {
					$out[] = array( tkx_url_date( $date ), $date );
				}
				break;

			case 'dai':
				foreach ( tkx_provinces() as $slug => $p ) {
					if ( 'mb' === $p['region'] ) {
						continue;
					}
					foreach ( tkx_province_draws( $slug ) as $d ) {
						$out[] = array( tkx_url_province( $slug, $d['d'] ), $d['d'] );
					}
				}
				break;

			case 'vietlott':
				foreach ( array_keys( tkx_vl_games() ) as $game ) {
					foreach ( array_unique( array_column( tkx_vl_draws( $game ), 'd' ) ) as $date ) {
						$out[] = array( tkx_url_vietlott( $game, $date ), $date );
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
