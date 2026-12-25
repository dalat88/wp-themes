<?php
defined('ABSPATH') || exit;

function utdc_margin_cell(array $m): string
{
    $mw = array_filter(array_values((array) ($m['odds']['mw'] ?? array())), fn ($p) => is_numeric($p) && $p > 1);
    return '<td class="utdc-pricelist-margin utdc-pricelist-first">' . (count($mw) === 3 ? esc_html(number_format(utdc_mk_margin($mw), 1, ',', '')) . '%' : '—') . '</td>';
}

function utdc_price_row(array $m): string
{
    return '<tr><td class="utdc-pricelist-time">' . utdc_mk_when($m) . '</td><td class="utdc-pricelist-match">' . utdc_mk_teams($m, 20) . utdc_mk_chance($m) . '</td>'
        . utdc_mk_tds($m, 'mw') . utdc_margin_cell($m) . utdc_mk_tds($m, 'ah') . utdc_mk_tds($m, 'ou') . '</tr>';
}

function utdc_price_head(): string
{
    return '<tr><th rowspan="2">Giờ</th><th rowspan="2">Trận đấu và khả năng theo giá</th><th class="utdc-pricelist-first" colspan="3">1X2</th><th class="utdc-pricelist-first" rowspan="2">Biên</th><th class="utdc-pricelist-first" colspan="3">Chấp</th><th class="utdc-pricelist-first" colspan="3">Tài xỉu</th></tr>'
        . '<tr><th class="utdc-pricelist-first">1</th><th>X</th><th>2</th><th class="utdc-pricelist-first">Kèo</th><th>Chủ</th><th>Khách</th><th class="utdc-pricelist-first">Kèo</th><th>Tài</th><th>Xỉu</th></tr>';
}

add_filter('utdc_odds_board', function ($html, string $date, bool $rest): string {
    $group = fn (array $g) => utdc_mk_table(array_map(fn ($m) => $m + array('league_rec' => $g['league']), $g['matches']), '', 'utdc_price_row', '', 12);
    return utdc_mk_board($date, $rest, $group, utdc_mk_table(array(), utdc_price_head(), 'utdc_price_row', 'utdc-with-head', 12));
}, 10, 3);


function utdc_valid_quotes(array $rows,string $key='mw'): array {
    return array_values(array_filter($rows,static function($m)use($key){
        $v=$m['odds'][$key]??[];
        return count($v)===3&&count(array_filter($v,'is_numeric'))===3&&min(array_slice($v,$key==='mw'?0:1))>1;
    }));
}
function utdc_tiles(array $rows,string $key='mw',int $limit=6,bool $chance=false): void {
    $labels=['mw'=>['Chủ','Hòa','Khách'],'ou'=>['Mốc','Tài','Xỉu'],'ah'=>['Chấp','Chủ','Khách']];
    $cards=array_slice(utdc_valid_quotes($rows,$key),0,$limit);
    if(!$cards)echo utdc_empty('Chưa đủ ba giá trị cho nhóm này.');
    foreach($cards as $m): ?>
    <article class="utdc-slip">
        <header><b><?php echo esc_html($m['league_rec']['short']); ?></b><time><?php echo esc_html(utdc_time($m['ts'],'d/m · H:i')); ?></time></header>
        <?php echo utdc_mk_teams($m,32); ?>
        <div class="utdc-triplet"><?php foreach(array_values($m['odds'][$key]) as $i=>$price): ?>
            <span><small><?php echo esc_html($labels[$key][$i]); ?></small><b><?php echo esc_html($price); ?></b></span>
        <?php endforeach; ?></div>
        <?php if($chance)echo utdc_mk_chance($m); ?>
    </article>
    <?php endforeach;
}
function utdc_metrics(array $values): void {
    echo '<div class="utdc-metrics">';
    foreach($values as $key=>$val)echo '<div>'.esc_html($key).'<b>'.esc_html($val).'</b></div>';
    echo '</div>';
}
function utdc_prices_by_source(array $m): array {
    $out=[];
    foreach($m['src'] as $name=>$markets){
        $q=$markets['mw'][0]??[];
        if(count($q)===3&&count(array_filter($q,'is_numeric'))===3&&min($q)>1)$out[$name]=array_values($q);
    }
    return $out;
}
