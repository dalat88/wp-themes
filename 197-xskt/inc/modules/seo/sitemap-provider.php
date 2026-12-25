<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

class SKT_Sitemap_Provider extends WP_Sitemaps_Provider {

	private const PER_PAGE = 2000;

	public function __construct() {
		$this->name        = 'xskt';
		$this->object_type = 'xskt';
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
		$today = skt_today();
		switch ( $subtype ) {
			case 'trang':
				$out[] = array( skt_url(), $today );
				$out[] = array( skt_url( 'quay-thu-xo-so' ), '' );
				$out[] = array( skt_url( 'lich-mo-thuong' ), '' );
				$out[] = array( skt_url( 'do-ve-so' ), '' );
				$out[] = array( skt_url( 'in-ve-so' ), '' );
				$out[] = array( skt_url( 'so-mo' ), '' );
				$out[] = array( skt_url( 'so-ket-qua' ), $today );
				$out[] = array( skt_url_vietlott(), $today );
				$out[] = array( skt_url_stats(), $today );
				foreach ( skt_regions() as $id => $r ) {
					$out[] = array( skt_url_region( $id ), skt_region_latest_date( $id ) );
					foreach ( array_keys( skt_weekdays() ) as $wd ) {
						$out[] = array( skt_url_region_weekday( $id, $wd ), '' );
					}
				}
				foreach ( array_keys( skt_provinces() ) as $slug ) {
					$out[] = array( skt_url_province( $slug ), '' );
				}
				foreach ( array_keys( skt_vl_games() ) as $game ) {
					$out[] = array( skt_url_vietlott( $game ), $today );
				}
				foreach ( array_keys( skt_stat_types() ) as $type ) {
					foreach ( skt_stat_targets() as $target ) {
						$out[] = array( skt_url_stats( $type, $target ), '' );
					}
				}
				break;

			case 'ngay':
				$dates = array();
				foreach ( array_keys( skt_regions() ) as $id ) {
					foreach ( skt_region_draws( $id ) as $d ) {
						if ( skt_draw_complete( $d ) ) {
							$out[]             = array( skt_url_region_date( $id, $d['d'] ), $d['d'] );
							$dates[ $d['d'] ] = true;
						}
					}
				}
				krsort( $dates );
				foreach ( array_keys( $dates ) as $date ) {
					$out[] = array( skt_url_date( $date ), $date );
				}
				break;

			case 'dai':
				foreach ( skt_provinces() as $slug => $p ) {
					if ( 'mb' === $p['region'] ) {
						continue;
					}
					foreach ( skt_province_draws( $slug ) as $d ) {
						$out[] = array( skt_url_province( $slug, $d['d'] ), $d['d'] );
					}
				}
				break;

			case 'vietlott':
				foreach ( array_keys( skt_vl_games() ) as $game ) {
					foreach ( array_unique( array_column( skt_vl_draws( $game ), 'd' ) ) as $date ) {
						$out[] = array( skt_url_vietlott( $game, $date ), $date );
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
