<?php
declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

add_action(
	'rest_api_init',
	static function (): void {
		register_rest_route(
			'xsmn/v1',
			'/more',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'args'                => array(
					'kind'   => array(
						'required'          => true,
						'validate_callback' => static fn( $v ) => in_array( (string) $v, array( 'region', 'province', 'vietlott' ), true ),
					),
					'key'    => array(
						'required'          => true,
						'sanitize_callback' => 'sanitize_key',
					),
					'offset' => array(
						'required'          => true,
						'sanitize_callback' => 'absint',
					),
				),
				'callback'            => static function ( WP_REST_Request $req ): WP_REST_Response {
					$kind = (string) $req['kind'];
					$key  = (string) $req['key'];
					$ok   = ( 'region' === $kind && isset( smn_regions()[ $key ] ) )
						|| ( 'province' === $kind && smn_province( $key ) )
						|| ( 'vietlott' === $kind && isset( smn_vl_games()[ $key ] ) );
					if ( ! $ok ) {
						return new WP_REST_Response( array( 'html' => '', 'next' => 0 ), 404 );
					}
					[ $html, $next ] = smn_more_items( $kind, $key, max( 1, (int) $req['offset'] ) );
					return smn_rest_cached( array( 'html' => $html, 'next' => $next ), 300 );
				},
			)
		);

		$region_arg = array(
			'required'          => true,
			'validate_callback' => static fn( $v ) => isset( smn_regions()[ (string) $v ] ),
		);
		register_rest_route(
			'xsmn/v1',
			'/specials',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'args'                => array(
					'target' => $region_arg,
					'month'  => array(
						'required'          => true,
						'validate_callback' => static fn( $v ) => (bool) preg_match( '/^\d{4}-\d{2}$/', (string) $v ),
					),
				),
				'callback'            => static function ( WP_REST_Request $req ): WP_REST_Response {
					$target = (string) $req['target'];
					$month  = (string) $req['month'];
					$months = smn_specials_by_month( $target );
					if ( ! isset( $months[ $month ] ) ) {
						return new WP_REST_Response( array( 'html' => '' ), 404 );
					}
					return smn_rest_cached( array( 'html' => smn_specials_month_panel( $target, $month, $months ) ), substr( smn_today(), 0, 7 ) === $month ? 300 : 86400 );
				},
			)
		);

		register_rest_route(
			'xsmn/v1',
			'/board',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'args'                => array(
					'region' => $region_arg,
					'date'   => array(
						'required'          => true,
						'validate_callback' => static fn( $v ) => smn_valid_date( (string) $v ),
					),
					'single' => array(
						'sanitize_callback' => 'sanitize_title',
					),
					'loto'   => array(
						'sanitize_callback' => 'absint',
					),
				),
				'callback'            => 'smn_rest_board',
			)
		);
		register_rest_route(
			'xsmn/v1',
			'/vl',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'args'                => array(
					'game' => array(
						'required'          => true,
						'validate_callback' => static fn( $v ) => isset( smn_vl_games()[ (string) $v ] ),
					),
				),
				'callback'            => static function ( WP_REST_Request $req ): WP_REST_Response {
					$draws = smn_vl_draws( (string) $req['game'], 2 );
					$card  = array( 'live' => true, 'full' => ! empty( $req['full'] ) );
					return smn_rest_cached(
						array(
							'ky'   => $draws[0]['ky'] ?? '',
							'html' => $draws ? smn_vl_card( $draws[0], $card ) : '',
							'row'  => isset( $draws[1] ) ? smn_vl_row( $draws[1] ) : '',
						),
						10
					);
				},
			)
		);
		register_rest_route(
			'xsmn/v1',
			'/frag',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'callback'            => static function (): WP_REST_Response {
					return smn_rest_cached(
						array(
							'sig' => smn_live_sig(),
							'mq'  => smn_cached_fragment( 'mq', 'smn_marquee' ),
							'sl'  => smn_cached_fragment( 'sl', 'smn_sidebar_left' ),
							'sr'  => smn_cached_fragment( 'sr', 'smn_sidebar_right' ),
						),
						10
					);
				},
			)
		);
		register_rest_route(
			'xsmn/v1',
			'/live',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'callback'            => 'smn_rest_live',
			)
		);
	}
);

function smn_rest_live(): WP_REST_Response {
	$live    = smn_live();
	$regions = array();
	foreach ( array_keys( smn_regions() ) as $r ) {
		if ( empty( $live[ $r ] ) || ! is_array( $live[ $r ] ) ) {
			continue;
		}
		$draw = smn_norm_draw( $r, $live[ $r ] );
		if ( ! $draw ) {
			continue;
		}
		$ps = $draw['ps'];
		if ( 'mb' === $r ) {
			$ps = array( 'mb' => (array) reset( $ps ) );
		}
		$regions[ $r ] = array(
			'd'        => $draw['d'],
			'state'    => (string) ( $live[ $r ]['state'] ?? '' ),
			'complete' => smn_draw_complete( $draw ),
			'ps'       => $ps,
		);
	}
	return smn_rest_cached(
		array(
			'd'          => (string) ( $live['d'] ?? '' ),
			'active'     => ! empty( $live['active'] ),
			'region'     => (string) ( $live['region'] ?? '' ),
			'state'      => (string) ( $live['state'] ?? '' ),
			'updated_at' => (string) ( $live['updated_at'] ?? '' ),
			'today'      => smn_today(),
			'phases'     => smn_region_phases(),
			'order'      => smn_region_order(),
			'sig'        => smn_live_sig(),
			'pending'    => smn_live_pending(),
			'regions'    => $regions,
		),
		4
	);
}

function smn_rest_board( WP_REST_Request $req ): WP_REST_Response {
	$region = (string) $req['region'];
	$date   = (string) $req['date'];
	$single = (string) ( $req['single'] ?? '' );
	$draw   = smn_region_draw_on( $region, $date );
	$html   = '';
	if ( $draw ) {
		$html = smn_board(
			$draw,
			array(
				'single' => $single,
				'loto'   => 1 === (int) ( $req['loto'] ?? 1 ),
				'nav'    => false,
			)
		);
	}
	return smn_rest_cached(
		array(
			'html'     => $html,
			'complete' => $draw ? smn_draw_complete( $draw ) : false,
			'phases'   => smn_region_phases(),
		),
		5
	);
}

function smn_rest_cached( array $data, int $max_age ): WP_REST_Response {
	$res = new WP_REST_Response( $data );
	$res->header( 'Cache-Control', 'public, max-age=' . $max_age );
	return $res;
}
