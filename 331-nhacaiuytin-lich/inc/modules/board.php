<?php
defined('ABSPATH') || exit;

function utli_margin_cell(array $m): string
{
    $mw = array_filter(array_values((array) ($m['odds']['mw'] ?? array())), fn ($p) => is_numeric($p) && $p > 1);
    return '<td class="utli-exchange-margin utli-exchange-first">' . (count($mw) === 3 ? esc_html(number_format(utli_mk_margin($mw), 1, ',', '')) . '%' : '—') . '</td>';
}

function utli_price_row(array $m): string
{
    return '<tr><td class="utli-exchange-time">' . utli_mk_when($m) . '</td><td class="utli-exchange-match">' . utli_mk_teams($m, 20) . utli_mk_chance($m) . '</td>'
        . utli_mk_tds($m, 'mw') . utli_margin_cell($m) . utli_mk_tds($m, 'ah') . utli_mk_tds($m, 'ou') . '</tr>';
}

function utli_price_head(): string
{
    return '<tr><th rowspan="2">Giờ</th><th rowspan="2">Trận đấu và khả năng theo giá</th><th class="utli-exchange-first" colspan="3">1X2</th><th class="utli-exchange-first" rowspan="2">Biên</th><th class="utli-exchange-first" colspan="3">Chấp</th><th class="utli-exchange-first" colspan="3">Tài xỉu</th></tr>'
        . '<tr><th class="utli-exchange-first">1</th><th>X</th><th>2</th><th class="utli-exchange-first">Kèo</th><th>Chủ</th><th>Khách</th><th class="utli-exchange-first">Kèo</th><th>Tài</th><th>Xỉu</th></tr>';
}

add_filter('utli_odds_board', function ($html, string $date, bool $rest): string {
    $group = fn (array $g) => utli_mk_table(array_map(fn ($m) => $m + array('league_rec' => $g['league']), $g['matches']), '', 'utli_price_row', '', 12);
    return utli_mk_board($date, $rest, $group, utli_mk_table(array(), utli_price_head(), 'utli_price_row', 'utli-may-head', 12));
}, 10, 3);


function utli_valid_quotes(array $rows,string $key='mw'): array {
    return array_values(array_filter($rows,static function($m)use($key){
        $v=$m['odds'][$key]??[];
        return count($v)===3&&count(array_filter($v,'is_numeric'))===3&&min(array_slice($v,$key==='mw'?0:1))>1;
    }));
}
function utli_tiles(array $rows,string $key='mw',int $limit=6,bool $chance=false): void {
    $labels=['mw'=>['Chủ','Hòa','Khách'],'ou'=>['Mốc','Tài','Xỉu'],'ah'=>['Chấp','Chủ','Khách']];
    $cards=array_slice(utli_valid_quotes($rows,$key),0,$limit);
    if(!$cards)echo utli_empty('Chưa đủ ba giá trị cho nhóm này.');
    foreach($cards as $m): ?>
    <article class="utli-slip">
        <header><b><?php echo esc_html($m['league_rec']['short']); ?></b><time><?php echo esc_html(utli_time($m['ts'],'d/m · H:i')); ?></time></header>
        <?php echo utli_mk_teams($m,32); ?>
        <div class="utli-triplet"><?php foreach(array_values($m['odds'][$key]) as $i=>$price): ?>
            <span><small><?php echo esc_html($labels[$key][$i]); ?></small><b><?php echo esc_html($price); ?></b></span>
        <?php endforeach; ?></div>
        <?php if($chance)echo utli_mk_chance($m); ?>
    </article>
    <?php endforeach;
}
function utli_metrics(array $values): void {
    echo '<div class="utli-metrics">';
    foreach($values as $key=>$val)echo '<div>'.esc_html($key).'<b>'.esc_html($val).'</b></div>';
    echo '</div>';
}
function utli_prices_by_source(array $m): array {
    $out=[];
    foreach($m['src'] as $name=>$markets){
        $q=$markets['mw'][0]??[];
        if(count($q)===3&&count(array_filter($q,'is_numeric'))===3&&min($q)>1)$out[$name]=array_values($q);
    }
    return $out;
}
