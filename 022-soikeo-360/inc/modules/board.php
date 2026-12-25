<?php
defined( 'ABSPATH' ) || exit;

function skts_price_row( array $m, array $markets = array( 'ou', 'mw', 'ah' ) ): string {
	return '<tr><td class="skts-trading-time">' . skts_mk_when( $m ) . '</td><td class="skts-trading-match">'
		. skts_mk_teams( $m ) . '</td>' . implode( '', array_map( fn ( $mk ) => skts_mk_tds( $m, $mk ), $markets ) )
		. '</tr>';
}

function skts_price_table( array $rows ): string {
	$handicap = (bool) array_filter( $rows, fn ( $m ) => (bool) skts_mk_cells( $m, 'ah' ) );
	$markets = $handicap ? array( 'ou', 'mw', 'ah' ) : array( 'ou', 'mw' );
	return skts_mk_table(
		$rows,
		skts_mk_head( array( 'Giờ', 'Trận đấu' ), $markets ),
		fn ( $m ) => skts_price_row( $m, $markets ),
		$handicap ? '' : 'skts-can-short',
		$handicap ? 11 : 8
	);
}

add_filter(
	'skts_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => skts_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'skts_price_row',
			'',
			11
		);
		return skts_mk_board( $date, $rest, $group, skts_mk_table(
			array(),
			skts_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'skts_price_row',
			'skts-can-head',
			11
		) );
	},
	10,
	3
);

function skts_valid_quotes( array $rows, string $key = 'mw' ): array {
	return array_values( array_filter(
		$rows,
		static function ( $m ) use ( $key ) {
			$v = $m['odds'][ $key ] ?? [];
			return count( $v ) === 3
				&& count( array_filter( $v, 'is_numeric' ) ) === 3
				&& min( array_slice( $v, $key === 'mw' ? 0 : 1 ) ) > 1;
		}
	) );
}

function skts_tiles( array $rows, string $key = 'mw', int $limit = 6 ): void {
	$labels = [ 'mw' => [ 'Chủ', 'Hòa', 'Khách' ], 'ou' => [ 'Mốc', 'Tài', 'Xỉu' ], 'ah' => [ 'Chấp', 'Chủ', 'Khách' ] ];
	$cards = array_slice( skts_valid_quotes( $rows, $key ), 0, $limit );
	if ( ! $cards ) {
		echo skts_empty( 'Chưa đủ ba giá trị cho nhóm này.' );
	}
	foreach ( $cards as $m ) :
		?>
    <article class="skts-quote">
        <header><b><?php echo esc_html( $m['league_rec']['short'] ); ?></b><time><?php echo esc_html( skts_time( $m['ts'], 'd/m · H:i' ) ); ?></time></header>
        <?php echo skts_mk_teams( $m, 32 ); ?>
        <div class="skts-triplet"><?php foreach ( array_values( $m['odds'][ $key ] ) as $i => $price ) : ?>
            <span><small><?php echo esc_html( $labels[ $key ][ $i ] ); ?></small><b><?php echo esc_html( $price ); ?></b></span>
        <?php endforeach; ?></div>
    </article>
    <?php
	endforeach;
}

function skts_metrics( array $values ): void {
	echo '<div class="skts-metrics">';
	foreach ( $values as $key => $val ) {
		echo '<div>' . esc_html( $key ) . '<b>' . esc_html( $val ) . '</b></div>';
	}
	echo '</div>';
}
