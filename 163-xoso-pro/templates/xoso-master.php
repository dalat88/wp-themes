<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$scope = (string) get_query_var( 'xu_archive' );
$bucket = (string) get_query_var( 'xu_bucket' );
$dir = (string) get_query_var( 'xu_directory' );
?>
<div id="primary" class="content-area"><main id="main" class="site-main"><?php do_action( 'generate_before_main_content' ); ?><article class="inside-article xp-master-archive"><h1><?php echo esc_html( Xoso_Master::title() ); ?></h1>
<?php
$link = static function ( $path, $label ) {
	echo '<li><a href="' . esc_url( Xoso_URLs::url( $path ) ) . '">' . esc_html( $label ) . '</a></li>';
};
if ( $scope === 'all' ) {
	echo '<p>Chọn phạm vi, năm và tháng để tra cứu từng kỳ có dữ liệu.</p><ul>';
	foreach ( Xoso_Master::scopes() as $key ) {
		$link( 'so-ket-qua/' . $key, Xoso_Master::label( $key ) );
	}
	echo '</ul>';
	echo '<h2>Trạng thái kỳ hôm nay</h2><ul>';
	foreach ( Xoso_Master::waiting_scopes() as $key ) {
		$link(
			trim(
				wp_parse_url( Xoso_Master::dated( $key, generate_xoso_live_clock()->format( 'Y-m-d' ) ), PHP_URL_PATH ),
				'/'
			),
			Xoso_Master::label( $key ) . ' hôm nay'
		);
	}
	echo '</ul>';
} elseif ( $scope ) {
	$items = Xoso_Master::history( $scope );
	echo '<nav><a href="' . esc_url( Xoso_URLs::url( 'so-ket-qua' ) ) . '">Kho tổng</a> · <a href="'
		. esc_url( Xoso_URLs::url( 'so-ket-qua/' . $scope ) ) . '">' . esc_html( Xoso_Master::label( $scope ) )
		. '</a></nav>';
	if ( ! is_wp_error( $items ) ) {
		if ( strlen( $bucket ) === 7 ) {
			echo '<h2>Các kỳ tháng ' . esc_html( $bucket ) . '</h2><ul>';
			foreach ( $items as $item ) {
				if ( strpos( $item['d'], $bucket ) === 0 ) {
					$link(
						trim( wp_parse_url( Xoso_Master::dated( $scope, $item['d'] ), PHP_URL_PATH ), '/' ),
						Xoso_Master::label( $scope ) . ' ' . generate_xoso_live_date( $item['d'] )
					);
				}
			}
			echo '</ul>';
		} else {
			$keys = array();
			foreach ( $items as $item ) {
				if ( ! $bucket || strpos( $item['d'], $bucket ) === 0 ) {
					$keys[ substr( $item['d'], 0, $bucket ? 7 : 4 ) ] = true;
				}
			}
			echo '<h2>' . ( $bucket ? 'Chọn tháng' : 'Chọn năm' ) . '</h2><ul>';
			foreach ( array_keys( $keys ) as $key ) {
				$link( 'so-ket-qua/' . $scope . '/' . $key, $key );
			}
			echo '</ul>';
			if ( ! $bucket ) {
				$base = preg_replace( '/^xs-/', '', $scope );
				$has_period = $scope === 'xsmb' || isset( Xoso_URLs::stations()[ $base ] );
				if ( $has_period ) {
					echo '<h2>Sổ kết quả theo số kỳ</h2><ul>';
					foreach ( Xoso_URLs::ranges() as $range => $n ) {
						$link( 'so-ket-qua/' . $scope . '/' . $range, $n . ' kỳ' );
					}
					echo '</ul>';
				}
			}
		}
	}
} elseif ( $dir === 'numbers' ) {
	xoso_url_number_directory( 'mien-bac' );
} elseif ( $dir === 'stats' || strpos( $dir, 'stats-' ) === 0 ) {
	if ( $dir === 'stats' ) {
		echo '<ul>';
		foreach ( Xoso_URLs::stats() as $slug => $type ) {
			if ( isset( generate_xoso_stats_types()[ $type ] ) ) {
				$link( 'thong-ke-' . $slug, generate_xoso_stats_types()[ $type ]['label'] );
			}
		}
		echo '</ul>';
	} else {
		$slug = substr( $dir, 6 );
		echo '<ul>';
		foreach ( array_merge( Xoso_URLs::regions(), array_keys( Xoso_URLs::stations() ) ) as $key ) {
			$link(
				'thong-ke-' . $slug . '/' . Xoso_Master::stat_scope( $key ),
				Xoso_Master::label( Xoso_Master::result_scope( $key ) )
			);
		}
		if ( $slug === 'tan-suat' ) {
			foreach ( Xoso_URLs::products() as $key => $source ) {
				$link( 'thong-ke-tan-suat/' . $key, Xoso_Master::label( $key ) );
			}
		}
		echo '</ul>';
	}
} elseif ( $dir === 'dream-groups' ) {
	echo '<ul>';
	foreach ( generate_xoso_dream_categories() as $key => $label ) {
		if ( $key !== 'all' ) {
			$link( 'so-mo/nhom/' . ( Xoso_Master::groups()[ $key ] ?? $key ), $label );
		}
	}
	echo '</ul>';
} elseif ( $dir === 'forecast' || get_query_var( 'xu_editor' ) ) {
	if ( $dir === 'forecast' ) {
		echo '<nav class="xp-region-pills" aria-label="Dự đoán theo miền">';
		foreach ( Xoso_URLs::regions() as $r ) {
			echo '<a href="' . esc_url( Xoso_URLs::url( 'du-doan/' . $r ) ) . '">'
				. esc_html( Xoso_Master::label( $r ) ) . '</a> ';
		}
		echo '</nav>';
	}
	$posts = Xoso_Master::editor_posts(
		get_query_var( 'xu_editor' ) ? $bucket : '',
		(string) get_query_var( 'xu_editor' )
	);
	$region = (string) get_query_var( 'xu_scope' );
	$cards = array();
	foreach ( $posts as $post ) {
		$path = Xoso_URLs::post_path( $post );
		if ( $dir === 'forecast' && strpos( $path, 'du-doan/' . ( $region ? $region . '-' : '' ) ) !== 0 ) {
			continue;
		}
		$cards[] = $post;
		if ( count( $cards ) >= 12 && $dir === 'forecast' ) {
			break;
		}
	}
	generate_xoso_render_post_cards( $cards );
}
?>
</article><?php Xoso_Master::date_navigation(); ?></main></div><?php
generate_xoso_finish_api_layout();
get_footer();
?>
