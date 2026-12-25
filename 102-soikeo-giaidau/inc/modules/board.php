<?php
defined( 'ABSPATH' ) || exit;

function skgd_price_row( array $m ): string {
	return '<tr><td class="skgd-figures-time">' . skgd_mk_when( $m ) . '</td><td class="skgd-figures-match">' . skgd_mk_teams( $m )
		. '</td>' . skgd_mk_tds( $m, 'ou' ) . skgd_mk_tds( $m, 'mw' ) . skgd_mk_tds( $m, 'ah' ) . '</tr>';
}

function skgd_price_table( array $rows ): string {
	return skgd_mk_table(
		$rows,
		skgd_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
		'skgd_price_row',
		'',
		11
	);
}

add_filter(
	'skgd_odds_board',
	function ( $html, string $date, bool $rest ): string {
		$group = fn ( array $g ) => skgd_mk_table(
			array_map( fn ( $m ) => $m + array( 'league_rec' => $g['league'] ), $g['matches'] ),
			'',
			'skgd_price_row',
			'',
			11
		);
		return skgd_mk_board( $date, $rest, $group, skgd_mk_table(
			array(),
			skgd_mk_head( array( 'Giờ', 'Trận đấu' ), array( 'ou', 'mw', 'ah' ) ),
			'skgd_price_row',
			'skgd-as-head',
			11
		) );
	},
	10,
	3
);

function skgd_slip( array $m ): string {
	$team = fn ( array $t ) => '<span>' . skgd_img( 'teams', $t['logo'], 'Logo ' . $t['name'], 44 ) . '<b>'
		. esc_html( $t['name'] ) . '</b></span>';
	$lines = '';
	foreach ( array( 'ah' => 'Chấp', 'ou' => 'Tài xỉu', 'mw' => '1X2' ) as $mk => $label ) {
		$cells = skgd_mk_cells( $m, $mk );
		$lines .= '<tr><th scope="row">' . $label . '</th>'
			. ( $cells ? '<td>' . implode( '</td><td>', $cells ) . '</td>' : '<td colspan="3">chưa có giá</td>' )
			. '</tr>';
	}
	return '<article class="skgd-slip"><header>' . skgd_mk_when( $m ) . '<a href="'
		. esc_url( skgd_league_url( $m['league_rec'] ) ) . '">' . esc_html( $m['league_rec']['short'] ) . '</a></header>'
		. '<a class="skgd-slip-matchup" href="' . esc_url( skgd_match_url( $m ) ) . '">' . $team( $m['home'] ) . '<i>gặp</i>'
		. $team( $m['away'] ) . '</a>' . '<table><tbody>' . $lines . '</tbody></table>' . skgd_mk_chance( $m )
		 . '<footer><a href="' . esc_url(skgd_match_url($m)) . '">Xem đối đầu và phong độ ↗</a></footer></article>';
}

function skgd_valid_quotes(array $rows,string $key='mw'): array {
    return array_values(array_filter($rows,static function($m)use($key){
        $v=$m['odds'][$key]??[];
        return count($v)===3&&count(array_filter($v,'is_numeric'))===3&&min(array_slice($v,$key==='mw'?0:1))>1;
    }));
}
function skgd_tiles(array $rows,string $key='mw',int $limit=6,bool $chance=false): void {
    $labels=['mw'=>['Chủ','Hòa','Khách'],'ou'=>['Mốc','Tài','Xỉu'],'ah'=>['Chấp','Chủ','Khách']];
    $cards=array_slice(skgd_valid_quotes($rows,$key),0,$limit);
    if(!$cards)echo skgd_empty('Chưa đủ ba giá trị cho nhóm này.');
    foreach($cards as $m): ?>
    <article class="skgd-quote">
        <header><b><?php echo esc_html($m['league_rec']['short']); ?></b><time><?php echo esc_html(skgd_time($m['ts'],'d/m · H:i')); ?></time></header>
        <?php echo skgd_mk_teams($m,32); ?>
        <div class="skgd-triplet"><?php foreach(array_values($m['odds'][$key]) as $i=>$price): ?>
            <span><small><?php echo esc_html($labels[$key][$i]); ?></small><b><?php echo esc_html($price); ?></b></span>
        <?php endforeach; ?></div>
        <?php if($chance)echo skgd_mk_chance($m); ?>
    </article>
    <?php endforeach;
}
function skgd_metrics(array $values): void {
    echo '<div class="skgd-metrics">';
    foreach($values as $key=>$val)echo '<div>'.esc_html($key).'<b>'.esc_html($val).'</b></div>';
    echo '</div>';
}
function skgd_prices_by_source(array $m): array {
    $out=[];
    foreach($m['src'] as $name=>$markets){
        $q=$markets['mw'][0]??[];
        if(count($q)===3&&count(array_filter($q,'is_numeric'))===3&&min($q)>1)$out[$name]=array_values($q);
    }
    return $out;
}
