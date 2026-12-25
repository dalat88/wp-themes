<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

class KQX_RM_Sitemap implements \RankMath\Sitemap\Providers\Provider {

	private const PER_PAGE = 2000;
	private const TYPES    = array( 'kqx-trang' => 'trang', 'kqx-ngay' => 'ngay', 'kqx-dai' => 'dai', 'kqx-vietlott' => 'vietlott' );

	private KQX_Sitemap_Provider $source;

	public function __construct( KQX_Sitemap_Provider $source ) {
		$this->source = $source;
	}

	public function handles_type( $type ) {
		return isset( self::TYPES[ $type ] );
	}

	public function get_index_links( $max_entries ) {
		$links = array();
		foreach ( self::TYPES as $type => $sub ) {
			$urls = $this->source->urls( $sub );
			foreach ( array_chunk( $urls, self::PER_PAGE ) as $i => $chunk ) {
				$links[] = array_filter(
					array(
						'loc'     => \RankMath\Sitemap\Router::get_base_url( $type . '-sitemap' . ( $i ? $i + 1 : '' ) . '.xml' ),
						'lastmod' => max( array_column( $chunk, 1 ) ),
					)
				);
			}
		}
		return $links;
	}

	public function get_sitemap_links( $type, $max_entries, $current_page ) {
		$chunk = array_slice( $this->source->urls( self::TYPES[ $type ] ), ( max( 1, (int) $current_page ) - 1 ) * self::PER_PAGE, self::PER_PAGE );
		return array_map(
			static fn( array $u ): array => array(
				'loc' => $u[0],
				'mod' => $u[1],
			),
			$chunk
		);
	}
}
