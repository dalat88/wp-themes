<?php
defined('ABSPATH') || exit;

add_filter('knpr_api_first_feeds', fn ($feeds) => array_merge($feeds, array_map(fn ($day) => 'odds/' . knpr_today('Ymd', $day) . '.json', array(-1, 1, 2))));

function knpr_keo_pool(): array
{
    static $pool = null;
    return $pool ??= array_merge(knpr_keo_flat(knpr_today('Ymd')), knpr_keo_flat(knpr_today('Ymd', 1)));
}

function knpr_num($v): ?float
{
    return is_numeric($v) ? (float) $v : null;
}

function knpr_when(int $ts): string
{
    $day = knpr_time($ts, 'Ymd');
    $label = $day === knpr_today('Ymd') ? 'Hôm nay' : ($day === knpr_today('Ymd', 1) ? 'Ngày mai' : knpr_time($ts, 'd/m'));
    return $label . ' ' . knpr_time($ts);
}

function knpr_side(array $team, int $size = 18): string
{
    return '<span class="knpr-sidepart">' . knpr_img('teams', $team['logo'], 'Logo ' . $team['name'], $size) . '<span>' . esc_html($team['name']) . '</span></span>';
}

function knpr_keo_spot(): string
{
    $pool = array_values(array_filter(knpr_keo_next(), fn ($m) => knpr_num($m['odds']['mw'][0] ?? null) && (int) $m['ts'] > time()));
    if (!$pool) {
        return '';
    }
    $gap = fn ($m) => abs(1 / max(1.01, (float) $m['odds']['mw'][0]) - 1 / max(1.01, (float) ($m['odds']['mw'][2] ?? 0)));
    usort($pool, fn ($a, $b) => array(knpr_keo_rank($a), $gap($a), $a['ts']) <=> array(knpr_keo_rank($b), $gap($b), $b['ts']));
    $m = $pool[0];
    $lg = $m['league_rec'];
    $block = function (string $label, string $mk, array $heads) use ($m) {
        return '<div class="knpr-spot-trading"><b>' . esc_html($label) . '</b><div class="knpr-spot-heads">'
            . implode('', array_map(fn ($h) => '<i>' . esc_html($h) . '</i>', $heads)) . '</div><div class="knpr-kb-trading">' . knpr_keo_market($m, $mk) . '</div></div>';
    };
    return '<article class="knpr-spot" aria-labelledby="knpr-spot-h">'
        . '<header class="knpr-spot-apex"><span class="knpr-eyebrow">Tâm điểm</span><a class="knpr-spot-comp" href="' . esc_url(knpr_league_url($lg)) . '">' . knpr_img('leagues', $lg['id'], 'Logo ' . $lg['name'], 18) . esc_html($lg['name']) . '</a></header>'
        . '<h2 class="screen-reader-text" id="knpr-spot-h">Trận tâm điểm: ' . esc_html($m['home']['name'] . ' vs ' . $m['away']['name']) . '</h2>'
        . '<a class="knpr-spot-fixture" href="' . esc_url(knpr_match_url($m)) . '">'
        . '<span class="knpr-spot-club">' . knpr_img('teams', $m['home']['logo'], 'Logo ' . $m['home']['name'], 56) . '<b>' . esc_html($m['home']['name']) . '</b></span>'
        . '<span class="knpr-spot-between"><time datetime="' . esc_attr(gmdate('c', (int) $m['ts'])) . '">' . esc_html(knpr_when((int) $m['ts'])) . '</time>'
        . '<span class="knpr-countdown" data-countdown="' . (int) $m['ts'] . '" aria-label="Thời gian đến giờ bóng lăn"></span></span>'
        . '<span class="knpr-spot-club">' . knpr_img('teams', $m['away']['logo'], 'Logo ' . $m['away']['name'], 56) . '<b>' . esc_html($m['away']['name']) . '</b></span></a>'
        . '<div class="knpr-spot-mks">' . $block('Tài xỉu', 'ou', array('Kèo', 'Tài', 'Xỉu')) . $block('1X2', 'mw', array('1', 'X', '2')) . $block('Châu Á', 'ah', array('Kèo', 'Chủ', 'Khách')) . '</div>'
        . '</article>';
}

function knpr_live_strip(int $max = 14): string
{
    $live = knpr_match_feed('live.json');
    if (is_wp_error($live)) {
        return '';
    }
    $rows = array_values(array_filter($live['matches'], fn ($m) => in_array(knpr_state($m), array('live', 'ht'), true)));
    if (!$rows) {
        return '';
    }
    usort($rows, fn ($a, $b) => array(!$a['hot'], $a['ts']) <=> array(!$b['hot'], $b['ts']));
    $html = '';
    foreach (array_slice($rows, 0, $max) as $m) {
        $score = knpr_score($m) ?? array(0, 0);
        $state = knpr_state($m);
        $html .= sprintf(
            '<a class="knpr-livechip knpr-st-%1$s" href="%2$s" data-mid="%3$d" data-ts="%4$d" data-state="%1$s"><b class="knpr-livechip-min" data-status>%5$s</b>'
            . '<span class="knpr-livechip-t">%6$s</span><span class="knpr-livechip-s" data-score><b>%7$d</b><i>-</i><b>%8$d</b></span><span class="knpr-livechip-t">%9$s</span></a>',
            esc_attr($state),
            esc_url(knpr_match_url($m)),
            (int) $m['id'],
            (int) $m['ts'],
            esc_html(knpr_status_label($m)),
            esc_html($m['home']['name']),
            (int) $score[0],
            (int) $score[1],
            esc_html($m['away']['name'])
        );
    }
    return '<section class="knpr-inplay" data-live-date="live" aria-labelledby="knpr-live-h"><header class="knpr-inplay-titlebar"><span class="knpr-pin" aria-hidden="true"></span>'
        . '<h2 id="knpr-live-h">Đang diễn ra <small>' . count($rows) . ' trận</small></h2><a href="' . esc_url(knpr_url('live')) . '">Tỷ số trực tuyến →</a></header>'
        . '<div class="knpr-inplay-track">' . $html . '</div></section>';
}

function knpr_insight_card(string $eyebrow, string $title, string $hint, array $rows): string
{
    if (!$rows) {
        return '';
    }
    $li = '';
    foreach ($rows as $i => [$m, $value]) {
        $li .= '<li><a href="' . esc_url(knpr_match_url($m)) . '"><span class="knpr-ins-n">' . ($i + 1) . '</span><span class="knpr-ins-m"><b>'
            . esc_html($m['home']['name']) . ' – ' . esc_html($m['away']['name']) . '</b><small>' . esc_html(knpr_when((int) $m['ts']) . ' · ' . ($m['league_rec']['name'] ?? '')) . '</small></span>'
            . '<span class="knpr-ins-v">' . $value . '</span></a></li>';
    }
    return '<article class="knpr-ins"><header><span class="knpr-eyebrow">' . esc_html($eyebrow) . '</span><h3>' . esc_html($title) . '</h3><p>' . esc_html($hint) . '</p></header><ol>' . $li . '</ol></article>';
}

function knpr_insights(int $n = 6): string
{
    $pool = knpr_keo_pool();
    if (!$pool) {
        return '';
    }
    $moves = array();
    foreach ($pool as $m) {
        $best = null;
        foreach (array(0 => 'Chủ', 1 => 'Hòa', 2 => 'Khách') as $i => $side) {
            $now = knpr_num($m['odds']['mw'][$i] ?? null);
            $was = knpr_num($m['open']['mw'][$i] ?? null);
            if ($now && $was && $now !== $was) {
                $pct = ($now - $was) / $was;
                if (!$best || abs($pct) > abs($best[0])) {
                    $best = array($pct, $side, $was, $now);
                }
            }
        }
        if ($best) {
            $moves[] = array($m, $best);
        }
    }
    usort($moves, fn ($a, $b) => abs($b[1][0]) <=> abs($a[1][0]));
    $moves = array_map(fn ($x) => array($x[0], '<i class="knpr-ins-sidepart">' . esc_html($x[1][1]) . '</i><span class="knpr-chip knpr-st-' . ($x[1][0] > 0 ? 'up' : 'down') . '">'
        . esc_html($x[1][2] . ' → ' . $x[1][3]) . ' ' . ($x[1][0] > 0 ? '▲' : '▼') . '</span>'), array_slice($moves, 0, $n));

    $goals = array_values(array_filter($pool, fn ($m) => knpr_num($m['odds']['ou'][0] ?? null) !== null));
    usort($goals, fn ($a, $b) => (float) $b['odds']['ou'][0] <=> (float) $a['odds']['ou'][0]);
    $goals = array_map(fn ($m) => array($m, '<i class="knpr-ins-sidepart">Mốc · giá Tài</i><span class="knpr-ins-record"><span class="knpr-chip knpr-st-gold">' . esc_html((string) $m['odds']['ou'][0]) . '</span>' . knpr_keo_cell((string) ($m['odds']['ou'][1] ?? ''), (float) $m['odds']['ou'][0] === (float) ($m['open']['ou'][0] ?? 0) ? (string) ($m['open']['ou'][1] ?? '') : null) . '</span>'), array_slice($goals, 0, $n));

    $fav = array();
    foreach ($pool as $m) {
        $h = knpr_num($m['odds']['mw'][0] ?? null);
        $a = knpr_num($m['odds']['mw'][2] ?? null);
        if ($h && $a) {
            $i = $h <= $a ? 0 : 2;
            $fav[] = array($m, min($h, $a), $m[$i ? 'away' : 'home']['name'], (string) ($m['open']['mw'][$i] ?? ''));
        }
    }
    usort($fav, fn ($x, $y) => $x[1] <=> $y[1]);
    $fav = array_map(fn ($x) => array($x[0], '<i class="knpr-ins-sidepart">' . esc_html($x[2]) . '</i>' . knpr_keo_cell((string) $x[1], $x[3])), array_slice($fav, 0, $n));

    $cards = knpr_insight_card('Biến động', 'Giá 1X2 thay đổi mạnh nhất', 'So với giá mở cửa, hôm nay và ngày mai.', $moves)
        . knpr_insight_card('Bàn thắng', 'Đường tài xỉu cao nhất', 'Nhà cái kỳ vọng nhiều bàn thắng nhất.', $goals)
        . knpr_insight_card('Cửa trên', 'Đội được đánh giá cao nhất', 'Giá thắng 1X2 thấp nhất của chủ hoặc khách.', $fav);
    return $cards === '' ? '' : '<section class="knpr-insights" aria-label="Phân tích tỷ lệ kèo">' . $cards . '</section>';
}

function knpr_league_odds(int $per = 8): string
{
    $by = array();
    foreach (array(0, 1, 2) as $d) {
        foreach (knpr_keo_flat(knpr_today('Ymd', $d)) as $m) {
            if (knpr_keo_rank($m) < 12) {
                $by[(int) $m['league_rec']['id']][] = $m;
            }
        }
    }
    if (!$by) {
        return '';
    }
    uksort($by, fn ($a, $b) => knpr_keo_rank(array('league_rec' => array('id' => $a))) <=> knpr_keo_rank(array('league_rec' => array('id' => $b))));
    $tabs = $panes = '';
    $first = true;
    foreach ($by as $id => $rows) {
        usort($rows, fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $lg = $rows[0]['league_rec'];
        $key = 'lg-' . $id;
        $tabs .= '<button type="button" role="tab" id="knpr-tab-' . $key . '" aria-controls="knpr-pane-' . $key . '" aria-selected="' . ($first ? 'true' : 'false') . '"' . ($first ? '' : ' tabindex="-1"') . '>'
            . knpr_img('leagues', $id, 'Logo ' . $lg['name'], 18) . '<span>' . esc_html($lg['short'] ?? $lg['name']) . '</span><small>' . count($rows) . '</small></button>';
        $list = '';
        foreach (array_slice($rows, 0, $per) as $m) {
            $list .= '<a class="knpr-lo-record" href="' . esc_url(knpr_match_url($m)) . '"><span class="knpr-lo-clock">' . esc_html(knpr_when((int) $m['ts'])) . '</span>'
                . '<span class="knpr-lo-sides">' . knpr_side($m['home']) . knpr_side($m['away']) . '</span>'
                . '<span class="knpr-lo-trading" data-l="Tài xỉu">' . knpr_keo_market($m, 'ou') . '</span>'
                . '<span class="knpr-lo-trading" data-l="1X2">' . knpr_keo_market($m, 'mw') . '</span>'
                . '<span class="knpr-lo-trading" data-l="Châu Á">' . knpr_keo_market($m, 'ah') . '</span></a>';
        }
        $panes .= '<div class="knpr-lo-pane" role="tabpanel" id="knpr-pane-' . $key . '" aria-labelledby="knpr-tab-' . $key . '"' . ($first ? '' : ' hidden') . '>'
            . '<div class="knpr-lo-titlebar" aria-hidden="true"><span>Giờ</span><span>Trận</span><span>Tài xỉu</span><span>1X2</span><span>Châu Á</span></div>' . $list
            . '<a class="knpr-lo-expand" href="' . esc_url(knpr_league_url($lg)) . '">Lịch, BXH, thống kê ' . esc_html($lg['name']) . ' →</a></div>';
        $first = false;
    }
    return '<section class="knpr-lo knpr-tablet-dismiss" aria-labelledby="knpr-lo-h"><header class="knpr-partbox-titlebar"><div><span class="knpr-eyebrow">3 ngày tới</span><h2 id="knpr-lo-h">Kèo các giải lớn</h2></div></header>'
        . '<div class="knpr-lo-tabline" role="tablist" aria-label="Giải đấu" data-tabs>' . $tabs . '</div>' . $panes . '</section>';
}

function knpr_ou_result(int $goals, float $line): array
{
    $d = round($goals - $line, 2);
    return match (true) {
        $d >= .5 => array('Tài', 'over'),
        $d > 0 => array('Tài ½', 'over'),
        $d === 0.0 => array('Hòa', 'push'),
        $d > -.5 => array('Xỉu ½', 'under'),
        default => array('Xỉu', 'under'),
    };
}

function knpr_keo_results(int $max = 12): string
{
    $ymd = knpr_today('Ymd', -1);
    $feed = knpr_match_feed('fixtures/' . $ymd . '.json');
    if (is_wp_error($feed)) {
        return '';
    }
    $odds = array();
    foreach (knpr_keo_flat($ymd, false) as $m) {
        $odds[(int) $m['id']] = $m;
    }
    $rows = array();
    $sum = array('over' => 0, 'under' => 0, 'push' => 0, 'fw' => 0, 'fd' => 0, 'fl' => 0);
    foreach ($feed['matches'] as $m) {
        $o = $odds[(int) $m['id']] ?? null;
        $score = knpr_state($m) === 'done' ? knpr_score($m) : null;
        if (!$o || !$score) {
            continue;
        }
        $line = knpr_num($o['odds']['ou'][0] ?? null);
        $ou = $line !== null ? knpr_ou_result($score[0] + $score[1], $line) : null;
        $h = knpr_num($o['odds']['mw'][0] ?? null);
        $a = knpr_num($o['odds']['mw'][2] ?? null);
        $fav = null;
        if ($h && $a && $h !== $a) {
            $diff = $h < $a ? $score[0] - $score[1] : $score[1] - $score[0];
            $fav = array($h < $a ? $m['home']['name'] : $m['away']['name'], min($h, $a), $diff > 0 ? array('Thắng', 'win') : ($diff === 0 ? array('Hòa', 'push') : array('Thua', 'lose')));
            $sum[array('win' => 'fw', 'push' => 'fd', 'lose' => 'fl')[$fav[2][1]]]++;
        }
        if ($ou) {
            $sum[$ou[1]]++;
        }
        $o['league_rec'] = $o['league_rec'] ?? array();
        $rows[] = array($o, $score, $line, $ou, $fav);
    }
    if (!$rows) {
        return '';
    }
    usort($rows, fn ($x, $y) => array(knpr_keo_rank($x[0]), $x[0]['ts']) <=> array(knpr_keo_rank($y[0]), $y[0]['ts']));
    $tr = '';
    foreach (array_slice($rows, 0, $max) as [$m, $score, $line, $ou, $fav]) {
        $tr .= '<tr><td class="knpr-kr-clock">' . esc_html(knpr_time((int) $m['ts'])) . '<small>' . esc_html($m['league_rec']['short'] ?? $m['league_rec']['name'] ?? '') . '</small></td>'
            . '<td class="knpr-kr-fixture"><a href="' . esc_url(knpr_match_url($m)) . '">' . knpr_side($m['home'], 16) . knpr_side($m['away'], 16) . '</a></td>'
            . '<td class="knpr-kr-points"><b>' . (int) $score[0] . '</b><b>' . (int) $score[1] . '</b></td>'
            . '<td>' . ($ou ? '<span class="knpr-kr-linebit">' . esc_html((string) $line) . '</span><span class="knpr-badge knpr-st-' . $ou[1] . '">' . esc_html($ou[0]) . '</span>' : '—') . '</td>'
            . '<td>' . ($fav ? '<span class="knpr-kr-fav">' . esc_html($fav[0]) . ' <i>' . esc_html((string) $fav[1]) . '</i></span><span class="knpr-badge knpr-st-' . $fav[2][1] . '">' . esc_html($fav[2][0]) . '</span>' : '—') . '</td></tr>';
    }
    $total = count($rows);
    $pct = fn ($n, $of) => $of ? round(100 * $n / $of) : 0;
    $ou_n = $sum['over'] + $sum['under'] + $sum['push'];
    $fav_n = $sum['fw'] + $sum['fd'] + $sum['fl'];
    $stats = '<ul class="knpr-kr-statistics">'
        . '<li><b>' . $total . '</b><span>Trận có kèo đã đá</span></li>'
        . '<li><b>' . $pct($sum['over'], $ou_n) . '%</b><span>Về Tài (' . $sum['over'] . '/' . $ou_n . ')</span><i style="--w:' . $pct($sum['over'], $ou_n) . '%"></i></li>'
        . '<li><b>' . $pct($sum['under'], $ou_n) . '%</b><span>Về Xỉu (' . $sum['under'] . '/' . $ou_n . ')</span><i style="--w:' . $pct($sum['under'], $ou_n) . '%"></i></li>'
        . '<li><b>' . $pct($sum['fw'], $fav_n) . '%</b><span>Cửa trên thắng (' . $sum['fw'] . '/' . $fav_n . ')</span><i style="--w:' . $pct($sum['fw'], $fav_n) . '%"></i></li></ul>';
    return '<section class="knpr-kr knpr-tablet-dismiss" aria-labelledby="knpr-kr-h"><header class="knpr-partbox-titlebar"><div><span class="knpr-eyebrow">' . esc_html(knpr_date_label(knpr_today('Y-m-d', -1))) . '</span>'
        . '<h2 id="knpr-kr-h">Kết quả đối chiếu kèo hôm qua</h2></div><a class="knpr-partbox-expand" href="' . esc_url(knpr_url('results')) . '">Tất cả kết quả →</a></header>' . $stats
        . '<div class="knpr-kr-shellbox"><table class="knpr-kr-table"><thead><tr><th>Giờ</th><th>Trận</th><th>Tỷ số</th><th>Tài xỉu</th><th>Cửa trên 1X2</th></tr></thead><tbody>' . $tr . '</tbody></table></div>'
        . '<p class="knpr-kr-sidenote">Đối chiếu tỷ số với đường tài xỉu và đội có giá 1X2 thấp hơn lúc đóng kèo. Dữ liệu thống kê, không phải gợi ý cá cược.</p></section>';
}


function knpr_market_rows(array $pool,string $mk): array {
    return array_values(array_filter($pool,fn($m)=>count(array_filter(array_slice($m['odds'][$mk]??[],0,3),'is_numeric'))===3));
}
function knpr_tiles(array $pool,string $mk,int $max=9): void {
    $labels=['ah'=>['Chấp','Chủ','Khách'],'ou'=>['Mốc','Tài','Xỉu'],'mw'=>['Chủ','Hòa','Khách']];
    $rows=array_slice(knpr_market_rows($pool,$mk),0,$max);
    if (!$rows) echo knpr_empty('Chưa có đủ tỷ lệ cho thị trường này.');
    foreach($rows as $m): ?>
    <a class="knpr-slip" href="<?php echo esc_url(knpr_match_url($m)); ?>">
        <span class="knpr-data"><b><?php echo esc_html($m['league_rec']['name']); ?></b><time><?php echo esc_html(knpr_when($m['ts'])); ?></time></span>
        <span class="knpr-double"><?php echo knpr_side($m['home'],32).knpr_side($m['away'],32); ?></span>
        <span class="knpr-quotes"><span><?php foreach($labels[$mk] as $label)echo '<small>'.esc_html($label).'</small>'; ?></span><span class="knpr-kb-trading"><?php echo knpr_keo_market($m,$mk); ?></span></span>
    </a>
    <?php endforeach;
}
function knpr_distribution(array $pool,string $mk): array {
    $bins=[];
    foreach(knpr_market_rows($pool,$mk) as $m)$bins[(string)$m['odds'][$mk][0]][]=$m;
    ksort($bins,SORT_NUMERIC);
    return $bins;
}
function knpr_bins(array $bins): void {
    if (!$bins) {echo knpr_empty('Chưa có mốc kèo từ API.');return;}
    $peak=max(array_map('count',$bins));
    echo '<nav class="knpr-scale" aria-label="Chọn mốc kèo">';
    foreach(array_values($bins) as $i=>$rows){
        echo '<a href="#band-'.$i.'"><strong>'.esc_html(array_keys($bins)[$i]).'</strong><i style="--portion:'.round(100*count($rows)/$peak).'%"></i><span>'.count($rows).' trận</span></a>';
    }
    echo '</nav>';
}
