<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

class XTT_Sitemap_Provider extends WP_Sitemaps_Provider {

	private const PER_PAGE = 2000;

	public function __construct() {
		$this->name        = 'xosotructiep';
		$this->object_type = 'xosotructiep';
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
		$today = xtt_today();
		switch ( $subtype ) {
			case 'trang':
				$out[] = array( xtt_url(), $today );
				$out[] = array( xtt_url( 'quay-thu-xo-so' ), '' );
				$out[] = array( xtt_url( 'lich-mo-thuong' ), '' );
				$out[] = array( xtt_url( 'do-ve-so' ), '' );
				$out[] = array( xtt_url( 'in-ve-so' ), '' );
				$out[] = array( xtt_url( 'so-mo' ), '' );
				$out[] = array( xtt_url( 'so-ket-qua' ), $today );
				$out[] = array( xtt_url_vietlott(), $today );
				$out[] = array( xtt_url_stats(), $today );
				foreach ( xtt_regions() as $id => $r ) {
					$out[] = array( xtt_url_region( $id ), xtt_region_latest_date( $id ) );
					foreach ( array_keys( xtt_weekdays() ) as $wd ) {
						$out[] = array( xtt_url_region_weekday( $id, $wd ), '' );
					}
				}
				foreach ( array_keys( xtt_provinces() ) as $slug ) {
					$out[] = array( xtt_url_province( $slug ), '' );
				}
				foreach ( array_keys( xtt_vl_games() ) as $game ) {
					$out[] = array( xtt_url_vietlott( $game ), $today );
				}
				foreach ( array_keys( xtt_stat_types() ) as $type ) {
					foreach ( xtt_stat_targets() as $target ) {
						$out[] = array( xtt_url_stats( $type, $target ), '' );
					}
				}
				break;

			case 'ngay':
				$dates = array();
				foreach ( array_keys( xtt_regions() ) as $id ) {
					foreach ( xtt_region_draws( $id ) as $d ) {
						if ( xtt_draw_complete( $d ) ) {
							$out[]             = array( xtt_url_region_date( $id, $d['d'] ), $d['d'] );
							$dates[ $d['d'] ] = true;
						}
					}
				}
				krsort( $dates );
				foreach ( array_keys( $dates ) as $date ) {
					$out[] = array( xtt_url_date( $date ), $date );
				}
				break;

			case 'dai':
				foreach ( xtt_provinces() as $slug => $p ) {
					if ( 'mb' === $p['region'] ) {
						continue;
					}
					foreach ( xtt_province_draws( $slug ) as $d ) {
						$out[] = array( xtt_url_province( $slug, $d['d'] ), $d['d'] );
					}
				}
				break;

			case 'vietlott':
				foreach ( array_keys( xtt_vl_games() ) as $game ) {
					foreach ( array_unique( array_column( xtt_vl_draws( $game ), 'd' ) ) as $date ) {
						$out[] = array( xtt_url_vietlott( $game, $date ), $date );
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
