<?php
defined('ABSPATH') || exit;

function utou_margin_cell(array $m): string
{
    $mw = array_filter(array_values((array) ($m['odds']['mw'] ?? array())), fn ($p) => is_numeric($p) && $p > 1);
    return '<td class="utou-trading-margin utou-trading-first">' . (count($mw) === 3 ? esc_html(number_format(utou_mk_margin($mw), 1, ',', '')) . '%' : '—') . '</td>';
}

function utou_price_row(array $m): string
{
    return '<tr><td class="utou-trading-time">' . utou_mk_when($m) . '</td><td class="utou-trading-match">' . utou_mk_teams($m, 20) . utou_mk_chance($m) . '</td>'
        . utou_mk_tds($m, 'mw') . utou_margin_cell($m) . utou_mk_tds($m, 'ah') . utou_mk_tds($m, 'ou') . '</tr>';
}

function utou_price_head(): string
{
    return '<tr><th rowspan="2">Giờ</th><th rowspan="2">Trận đấu và khả năng theo giá</th><th class="utou-trading-first" colspan="3">1X2</th><th class="utou-trading-first" rowspan="2">Biên</th><th class="utou-trading-first" colspan="3">Chấp</th><th class="utou-trading-first" colspan="3">Tài xỉu</th></tr>'
        . '<tr><th class="utou-trading-first">1</th><th>X</th><th>2</th><th class="utou-trading-first">Kèo</th><th>Chủ</th><th>Khách</th><th class="utou-trading-first">Kèo</th><th>Tài</th><th>Xỉu</th></tr>';
}

add_filter('utou_odds_board', function ($html, string $date, bool $rest): string {
    $group = fn (array $g) => utou_mk_table(array_map(fn ($m) => $m + array('league_rec' => $g['league']), $g['matches']), '', 'utou_price_row', '', 12);
    return utou_mk_board($date, $rest, $group, utou_mk_table(array(), utou_price_head(), 'utou_price_row', 'utou-be-head', 12));
}, 10, 3);


function utou_valid_quotes(array $rows,string $key='mw'): array {
    return array_values(array_filter($rows,static function($m)use($key){
        $v=$m['odds'][$key]??[];
        return count($v)===3&&count(array_filter($v,'is_numeric'))===3&&min(array_slice($v,$key==='mw'?0:1))>1;
    }));
}
function utou_tiles(array $rows,string $key='mw',int $limit=6,bool $chance=false): void {
    $labels=['mw'=>['Chủ','Hòa','Khách'],'ou'=>['Mốc','Tài','Xỉu'],'ah'=>['Chấp','Chủ','Khách']];
    $cards=array_slice(utou_valid_quotes($rows,$key),0,$limit);
    if(!$cards)echo utou_empty('Chưa đủ ba giá trị cho nhóm này.');
    foreach($cards as $m): ?>
    <article class="utou-slip">
        <header><b><?php echo esc_html($m['league_rec']['short']); ?></b><time><?php echo esc_html(utou_time($m['ts'],'d/m · H:i')); ?></time></header>
        <?php echo utou_mk_teams($m,32); ?>
        <div class="utou-triplet"><?php foreach(array_values($m['odds'][$key]) as $i=>$price): ?>
            <span><small><?php echo esc_html($labels[$key][$i]); ?></small><b><?php echo esc_html($price); ?></b></span>
        <?php endforeach; ?></div>
        <?php if($chance)echo utou_mk_chance($m); ?>
    </article>
    <?php endforeach;
}
function utou_metrics(array $values): void {
    echo '<div class="utou-metrics">';
    foreach($values as $key=>$val)echo '<div>'.esc_html($key).'<b>'.esc_html($val).'</b></div>';
    echo '</div>';
}
function utou_prices_by_source(array $m): array {
    $out=[];
    foreach($m['src'] as $name=>$markets){
        $q=$markets['mw'][0]??[];
        if(count($q)===3&&count(array_filter($q,'is_numeric'))===3&&min($q)>1)$out[$name]=array_values($q);
    }
    return $out;
}
