<?php
defined( 'ABSPATH' ) || exit;

function skli_price_row( array $m ): string {
	return '<tr><td class="skli-valuations-time">' . skli_mk_when( $m ) . '</td><td class="skli-valuations-match">' . skli_mk_teams( $m )
		. '</td>' . skli_mk_tds( $m, 'ou' ) . skli_mk_tds( $m, 'mw' ) . skli_mk_tds( $m, 'ah' ) . '</tr>';
}

function skli_price_table( array $rows ): string {
	return skli_mk_table(
		$rows,
		skli_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
		'skli_price_row',
		'',
		11
	);
}

add_filter(
	'skli_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => skli_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'skli_price_row',
			'',
			11
		);
		return skli_mk_board( $date, $rest, $group, skli_mk_table(
			array(),
			skli_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'skli_price_row',
			'skli-has-head',
			11
		) );
	},
	10,
	3
);

function skli_slip( array $m ): string {
	$team = fn ( array $t ) => '<span>' . skli_img( 'teams', $t['logo'], 'Logo ' . $t['name'], 44 ) . '<b>'
		. esc_html( $t['name'] ) . '</b></span>';
	$lines = '';
	foreach ( array( 'ah' => 'Chấp', 'ou' => 'Tài xỉu', 'mw' => '1X2' ) as $mk => $label ) {
		$cells = skli_mk_cells( $m, $mk );
		$lines .= '<tr><th scope="row">' . $label . '</th>'
			. ( $cells ? '<td>' . implode( '</td><td>', $cells ) . '</td>' : '<td colspan="3">chưa có giá</td>' )
			. '</tr>';
	}
	return '<article class="skli-slip"><header>' . skli_mk_when( $m ) . '<a href="'
		. esc_url( skli_league_url( $m['league_rec'] ) ) . '">' . esc_html( $m['league_rec']['short'] ) . '</a></header>'
		. '<a class="skli-slip-headtohead" href="' . esc_url( skli_match_url( $m ) ) . '">' . $team( $m['home'] ) . '<i>gặp</i>'
		. $team( $m['away'] ) . '</a>' . '<table><tbody>' . $lines . '</tbody></table>' . skli_mk_chance( $m )
		 . '<footer><a href="' . esc_url(skli_match_url($m)) . '">Xem đối đầu và phong độ ↗</a></footer></article>';
}

function skli_valid_quotes(array $rows,string $key='mw'): array {
    return array_values(array_filter($rows,static function($m)use($key){
        $v=$m['odds'][$key]??[];
        return count($v)===3&&count(array_filter($v,'is_numeric'))===3&&min(array_slice($v,$key==='mw'?0:1))>1;
    }));
}
function skli_tiles(array $rows,string $key='mw',int $limit=6,bool $chance=false): void {
    $labels=['mw'=>['Chủ','Hòa','Khách'],'ou'=>['Mốc','Tài','Xỉu'],'ah'=>['Chấp','Chủ','Khách']];
    $cards=array_slice(skli_valid_quotes($rows,$key),0,$limit);
    if(!$cards)echo skli_empty('Chưa đủ ba giá trị cho nhóm này.');
    foreach($cards as $m): ?>
    <article class="skli-quote">
        <header><b><?php echo esc_html($m['league_rec']['short']); ?></b><time><?php echo esc_html(skli_time($m['ts'],'d/m · H:i')); ?></time></header>
        <?php echo skli_mk_teams($m,32); ?>
        <div class="skli-triplet"><?php foreach(array_values($m['odds'][$key]) as $i=>$price): ?>
            <span><small><?php echo esc_html($labels[$key][$i]); ?></small><b><?php echo esc_html($price); ?></b></span>
        <?php endforeach; ?></div>
        <?php if($chance)echo skli_mk_chance($m); ?>
    </article>
    <?php endforeach;
}
function skli_metrics(array $values): void {
    echo '<div class="skli-metrics">';
    foreach($values as $key=>$val)echo '<div>'.esc_html($key).'<b>'.esc_html($val).'</b></div>';
    echo '</div>';
}
function skli_prices_by_source(array $m): array {
    $out=[];
    foreach($m['src'] as $name=>$markets){
        $q=$markets['mw'][0]??[];
        if(count($q)===3&&count(array_filter($q,'is_numeric'))===3&&min($q)>1)$out[$name]=array_values($q);
    }
    return $out;
}
