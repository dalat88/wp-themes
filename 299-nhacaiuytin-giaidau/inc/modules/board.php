<?php
defined('ABSPATH') || exit;

function utgd_margin_cell(array $m): string
{
    $mw = array_filter(array_values((array) ($m['odds']['mw'] ?? array())), fn ($p) => is_numeric($p) && $p > 1);
    return '<td class="utgd-trading-margin utgd-trading-first">' . (count($mw) === 3 ? esc_html(number_format(utgd_mk_margin($mw), 1, ',', '')) . '%' : '—') . '</td>';
}

function utgd_price_row(array $m): string
{
    return '<tr><td class="utgd-trading-time">' . utgd_mk_when($m) . '</td><td class="utgd-trading-match">' . utgd_mk_teams($m, 20) . utgd_mk_chance($m) . '</td>'
        . utgd_mk_tds($m, 'mw') . utgd_margin_cell($m) . utgd_mk_tds($m, 'ah') . utgd_mk_tds($m, 'ou') . '</tr>';
}

function utgd_price_head(): string
{
    return '<tr><th rowspan="2">Giờ</th><th rowspan="2">Trận đấu và khả năng theo giá</th><th class="utgd-trading-first" colspan="3">1X2</th><th class="utgd-trading-first" rowspan="2">Biên</th><th class="utgd-trading-first" colspan="3">Chấp</th><th class="utgd-trading-first" colspan="3">Tài xỉu</th></tr>'
        . '<tr><th class="utgd-trading-first">1</th><th>X</th><th>2</th><th class="utgd-trading-first">Kèo</th><th>Chủ</th><th>Khách</th><th class="utgd-trading-first">Kèo</th><th>Tài</th><th>Xỉu</th></tr>';
}

add_filter('utgd_odds_board', function ($html, string $date, bool $rest): string {
    $group = fn (array $g) => utgd_mk_table(array_map(fn ($m) => $m + array('league_rec' => $g['league']), $g['matches']), '', 'utgd_price_row', '', 12);
    return utgd_mk_board($date, $rest, $group, utgd_mk_table(array(), utgd_price_head(), 'utgd_price_row', 'utgd-sta-head', 12));
}, 10, 3);


function utgd_valid_quotes(array $rows,string $key='mw'): array {
    return array_values(array_filter($rows,static function($m)use($key){
        $v=$m['odds'][$key]??[];
        return count($v)===3&&count(array_filter($v,'is_numeric'))===3&&min(array_slice($v,$key==='mw'?0:1))>1;
    }));
}
function utgd_tiles(array $rows,string $key='mw',int $limit=6,bool $chance=false): void {
    $labels=['mw'=>['Chủ','Hòa','Khách'],'ou'=>['Mốc','Tài','Xỉu'],'ah'=>['Chấp','Chủ','Khách']];
    $cards=array_slice(utgd_valid_quotes($rows,$key),0,$limit);
    if(!$cards)echo utgd_empty('Chưa đủ ba giá trị cho nhóm này.');
    foreach($cards as $m): ?>
    <article class="utgd-slip">
        <header><b><?php echo esc_html($m['league_rec']['short']); ?></b><time><?php echo esc_html(utgd_time($m['ts'],'d/m · H:i')); ?></time></header>
        <?php echo utgd_mk_teams($m,32); ?>
        <div class="utgd-triplet"><?php foreach(array_values($m['odds'][$key]) as $i=>$price): ?>
            <span><small><?php echo esc_html($labels[$key][$i]); ?></small><b><?php echo esc_html($price); ?></b></span>
        <?php endforeach; ?></div>
        <?php if($chance)echo utgd_mk_chance($m); ?>
    </article>
    <?php endforeach;
}
function utgd_metrics(array $values): void {
    echo '<div class="utgd-metrics">';
    foreach($values as $key=>$val)echo '<div>'.esc_html($key).'<b>'.esc_html($val).'</b></div>';
    echo '</div>';
}
function utgd_prices_by_source(array $m): array {
    $out=[];
    foreach($m['src'] as $name=>$markets){
        $q=$markets['mw'][0]??[];
        if(count($q)===3&&count(array_filter($q,'is_numeric'))===3&&min($q)>1)$out[$name]=array_values($q);
    }
    return $out;
}
