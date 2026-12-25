<?php
defined('ABSPATH') || exit;

add_filter('knli_api_first_feeds', fn ($feeds) => array_merge($feeds, array_map(fn ($day) => 'odds/' . knli_today('Ymd', $day) . '.json', array(-1, 1, 2))));

function knli_keo_pool(): array
{
    static $pool = null;
    return $pool ??= array_merge(knli_keo_flat(knli_today('Ymd')), knli_keo_flat(knli_today('Ymd', 1)));
}

function knli_num($v): ?float
{
    return is_numeric($v) ? (float) $v : null;
}

function knli_when(int $ts): string
{
    $day = knli_time($ts, 'Ymd');
    $label = $day === knli_today('Ymd') ? 'Hôm nay' : ($day === knli_today('Ymd', 1) ? 'Ngày mai' : knli_time($ts, 'd/m'));
    return $label . ' ' . knli_time($ts);
}

function knli_side(array $team, int $size = 18): string
{
    return '<span class="knli-sidepart">' . knli_img('teams', $team['logo'], 'Logo ' . $team['name'], $size) . '<span>' . esc_html($team['name']) . '</span></span>';
}

function knli_keo_spot(): string
{
    $pool = array_values(array_filter(knli_keo_next(), fn ($m) => knli_num($m['odds']['mw'][0] ?? null) && (int) $m['ts'] > time()));
    if (!$pool) {
        return '';
    }
    $gap = fn ($m) => abs(1 / max(1.01, (float) $m['odds']['mw'][0]) - 1 / max(1.01, (float) ($m['odds']['mw'][2] ?? 0)));
    usort($pool, fn ($a, $b) => array(knli_keo_rank($a), $gap($a), $a['ts']) <=> array(knli_keo_rank($b), $gap($b), $b['ts']));
    $m = $pool[0];
    $lg = $m['league_rec'];
    $block = function (string $label, string $mk, array $heads) use ($m) {
        return '<div class="knli-spot-pricing"><b>' . esc_html($label) . '</b><div class="knli-spot-heads">'
            . implode('', array_map(fn ($h) => '<i>' . esc_html($h) . '</i>', $heads)) . '</div><div class="knli-kb-pricing">' . knli_keo_market($m, $mk) . '</div></div>';
    };
    return '<article class="knli-spot" aria-labelledby="knli-spot-h">'
        . '<header class="knli-spot-apex"><span class="knli-eyebrow">Tâm điểm</span><a class="knli-spot-series" href="' . esc_url(knli_league_url($lg)) . '">' . knli_img('leagues', $lg['id'], 'Logo ' . $lg['name'], 18) . esc_html($lg['name']) . '</a></header>'
        . '<h2 class="screen-reader-text" id="knli-spot-h">Trận tâm điểm: ' . esc_html($m['home']['name'] . ' vs ' . $m['away']['name']) . '</h2>'
        . '<a class="knli-spot-fixture" href="' . esc_url(knli_match_url($m)) . '">'
        . '<span class="knli-spot-club">' . knli_img('teams', $m['home']['logo'], 'Logo ' . $m['home']['name'], 56) . '<b>' . esc_html($m['home']['name']) . '</b></span>'
        . '<span class="knli-spot-middle"><time datetime="' . esc_attr(gmdate('c', (int) $m['ts'])) . '">' . esc_html(knli_when((int) $m['ts'])) . '</time>'
        . '<span class="knli-countdown" data-countdown="' . (int) $m['ts'] . '" aria-label="Thời gian đến giờ bóng lăn"></span></span>'
        . '<span class="knli-spot-club">' . knli_img('teams', $m['away']['logo'], 'Logo ' . $m['away']['name'], 56) . '<b>' . esc_html($m['away']['name']) . '</b></span></a>'
        . '<div class="knli-spot-mks">' . $block('Châu Á', 'ah', array('Kèo', 'Chủ', 'Khách')) . $block('Tài xỉu', 'ou', array('Kèo', 'Tài', 'Xỉu')) . $block('1X2', 'mw', array('1', 'X', '2')) . '</div>'
        . '</article>';
}

function knli_live_strip(int $max = 14): string
{
    $live = knli_match_feed('live.json');
    if (is_wp_error($live)) {
        return '';
    }
    $rows = array_values(array_filter($live['matches'], fn ($m) => in_array(knli_state($m), array('live', 'ht'), true)));
    if (!$rows) {
        return '';
    }
    usort($rows, fn ($a, $b) => array(!$a['hot'], $a['ts']) <=> array(!$b['hot'], $b['ts']));
    $html = '';
    foreach (array_slice($rows, 0, $max) as $m) {
        $score = knli_score($m) ?? array(0, 0);
        $state = knli_state($m);
        $html .= sprintf(
            '<a class="knli-livechip knli-be-%1$s" href="%2$s" data-mid="%3$d" data-ts="%4$d" data-state="%1$s"><b class="knli-livechip-min" data-status>%5$s</b>'
            . '<span class="knli-livechip-t">%6$s</span><span class="knli-livechip-s" data-score><b>%7$d</b><i>-</i><b>%8$d</b></span><span class="knli-livechip-t">%9$s</span></a>',
            esc_attr($state),
            esc_url(knli_match_url($m)),
            (int) $m['id'],
            (int) $m['ts'],
            esc_html(knli_status_label($m)),
            esc_html($m['home']['name']),
            (int) $score[0],
            (int) $score[1],
            esc_html($m['away']['name'])
        );
    }
    return '<section class="knli-nowon" data-live-date="live" aria-labelledby="knli-live-h"><header class="knli-nowon-lintel"><span class="knli-point" aria-hidden="true"></span>'
        . '<h2 id="knli-live-h">Đang diễn ra <small>' . count($rows) . ' trận</small></h2><a href="' . esc_url(knli_url('live')) . '">Tỷ số trực tuyến →</a></header>'
        . '<div class="knli-nowon-track">' . $html . '</div></section>';
}

function knli_insight_card(string $eyebrow, string $title, string $hint, array $rows): string
{
    if (!$rows) {
        return '';
    }
    $li = '';
    foreach ($rows as $i => [$m, $value]) {
        $li .= '<li><a href="' . esc_url(knli_match_url($m)) . '"><span class="knli-ins-n">' . ($i + 1) . '</span><span class="knli-ins-m"><b>'
            . esc_html($m['home']['name']) . ' – ' . esc_html($m['away']['name']) . '</b><small>' . esc_html(knli_when((int) $m['ts']) . ' · ' . ($m['league_rec']['name'] ?? '')) . '</small></span>'
            . '<span class="knli-ins-v">' . $value . '</span></a></li>';
    }
    return '<article class="knli-ins"><header><span class="knli-eyebrow">' . esc_html($eyebrow) . '</span><h3>' . esc_html($title) . '</h3><p>' . esc_html($hint) . '</p></header><ol>' . $li . '</ol></article>';
}

function knli_insights(int $n = 6): string
{
    $pool = knli_keo_pool();
    if (!$pool) {
        return '';
    }
    $moves = array();
    foreach ($pool as $m) {
        $best = null;
        foreach (array(0 => 'Chủ', 1 => 'Hòa', 2 => 'Khách') as $i => $side) {
            $now = knli_num($m['odds']['mw'][$i] ?? null);
            $was = knli_num($m['open']['mw'][$i] ?? null);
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
    $moves = array_map(fn ($x) => array($x[0], '<i class="knli-ins-sidepart">' . esc_html($x[1][1]) . '</i><span class="knli-chip knli-be-' . ($x[1][0] > 0 ? 'up' : 'down') . '">'
        . esc_html($x[1][2] . ' → ' . $x[1][3]) . ' ' . ($x[1][0] > 0 ? '▲' : '▼') . '</span>'), array_slice($moves, 0, $n));

    $goals = array_values(array_filter($pool, fn ($m) => knli_num($m['odds']['ou'][0] ?? null) !== null));
    usort($goals, fn ($a, $b) => (float) $b['odds']['ou'][0] <=> (float) $a['odds']['ou'][0]);
    $goals = array_map(fn ($m) => array($m, '<i class="knli-ins-sidepart">Mốc · giá Tài</i><span class="knli-ins-strand"><span class="knli-chip knli-be-gold">' . esc_html((string) $m['odds']['ou'][0]) . '</span>' . knli_keo_cell((string) ($m['odds']['ou'][1] ?? ''), (float) $m['odds']['ou'][0] === (float) ($m['open']['ou'][0] ?? 0) ? (string) ($m['open']['ou'][1] ?? '') : null) . '</span>'), array_slice($goals, 0, $n));

    $fav = array();
    foreach ($pool as $m) {
        $h = knli_num($m['odds']['mw'][0] ?? null);
        $a = knli_num($m['odds']['mw'][2] ?? null);
        if ($h && $a) {
            $i = $h <= $a ? 0 : 2;
            $fav[] = array($m, min($h, $a), $m[$i ? 'away' : 'home']['name'], (string) ($m['open']['mw'][$i] ?? ''));
        }
    }
    usort($fav, fn ($x, $y) => $x[1] <=> $y[1]);
    $fav = array_map(fn ($x) => array($x[0], '<i class="knli-ins-sidepart">' . esc_html($x[2]) . '</i>' . knli_keo_cell((string) $x[1], $x[3])), array_slice($fav, 0, $n));

    $cards = knli_insight_card('Biến động', 'Giá 1X2 thay đổi mạnh nhất', 'So với giá mở cửa, hôm nay và ngày mai.', $moves)
        . knli_insight_card('Bàn thắng', 'Đường tài xỉu cao nhất', 'Nhà cái kỳ vọng nhiều bàn thắng nhất.', $goals)
        . knli_insight_card('Cửa trên', 'Đội được đánh giá cao nhất', 'Giá thắng 1X2 thấp nhất của chủ hoặc khách.', $fav);
    return $cards === '' ? '' : '<section class="knli-insights" aria-label="Phân tích tỷ lệ kèo">' . $cards . '</section>';
}

function knli_league_odds(int $per = 8): string
{
    $by = array();
    foreach (array(0, 1, 2) as $d) {
        foreach (knli_keo_flat(knli_today('Ymd', $d)) as $m) {
            if (knli_keo_rank($m) < 12) {
                $by[(int) $m['league_rec']['id']][] = $m;
            }
        }
    }
    if (!$by) {
        return '';
    }
    uksort($by, fn ($a, $b) => knli_keo_rank(array('league_rec' => array('id' => $a))) <=> knli_keo_rank(array('league_rec' => array('id' => $b))));
    $tabs = $panes = '';
    $first = true;
    foreach ($by as $id => $rows) {
        usort($rows, fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $lg = $rows[0]['league_rec'];
        $key = 'lg-' . $id;
        $tabs .= '<button type="button" role="tab" id="knli-tab-' . $key . '" aria-controls="knli-pane-' . $key . '" aria-selected="' . ($first ? 'true' : 'false') . '"' . ($first ? '' : ' tabindex="-1"') . '>'
            . knli_img('leagues', $id, 'Logo ' . $lg['name'], 18) . '<span>' . esc_html($lg['short'] ?? $lg['name']) . '</span><small>' . count($rows) . '</small></button>';
        $list = '';
        foreach (array_slice($rows, 0, $per) as $m) {
            $list .= '<a class="knli-lo-strand" href="' . esc_url(knli_match_url($m)) . '"><span class="knli-lo-when">' . esc_html(knli_when((int) $m['ts'])) . '</span>'
                . '<span class="knli-lo-opponents">' . knli_side($m['home']) . knli_side($m['away']) . '</span>'
                . '<span class="knli-lo-pricing" data-l="Châu Á">' . knli_keo_market($m, 'ah') . '</span>'
                . '<span class="knli-lo-pricing" data-l="Tài xỉu">' . knli_keo_market($m, 'ou') . '</span>'
                . '<span class="knli-lo-pricing" data-l="1X2">' . knli_keo_market($m, 'mw') . '</span></a>';
        }
        $panes .= '<div class="knli-lo-pane" role="tabpanel" id="knli-pane-' . $key . '" aria-labelledby="knli-tab-' . $key . '"' . ($first ? '' : ' hidden') . '>'
            . '<div class="knli-lo-lintel" aria-hidden="true"><span>Giờ</span><span>Trận</span><span>Châu Á</span><span>Tài xỉu</span><span>1X2</span></div>' . $list
            . '<a class="knli-lo-others" href="' . esc_url(knli_league_url($lg)) . '">Lịch, BXH, thống kê ' . esc_html($lg['name']) . ' →</a></div>';
        $first = false;
    }
    return '<section class="knli-lo knli-slab-quit" aria-labelledby="knli-lo-h"><header class="knli-chapter-lintel"><div><span class="knli-eyebrow">3 ngày tới</span><h2 id="knli-lo-h">Kèo các giải lớn</h2></div></header>'
        . '<div class="knli-lo-panes" role="tablist" aria-label="Giải đấu" data-tabs>' . $tabs . '</div>' . $panes . '</section>';
}

function knli_ou_result(int $goals, float $line): array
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

function knli_keo_results(int $max = 12): string
{
    $ymd = knli_today('Ymd', -1);
    $feed = knli_match_feed('fixtures/' . $ymd . '.json');
    if (is_wp_error($feed)) {
        return '';
    }
    $odds = array();
    foreach (knli_keo_flat($ymd, false) as $m) {
        $odds[(int) $m['id']] = $m;
    }
    $rows = array();
    $sum = array('over' => 0, 'under' => 0, 'push' => 0, 'fw' => 0, 'fd' => 0, 'fl' => 0);
    foreach ($feed['matches'] as $m) {
        $o = $odds[(int) $m['id']] ?? null;
        $score = knli_state($m) === 'done' ? knli_score($m) : null;
        if (!$o || !$score) {
            continue;
        }
        $line = knli_num($o['odds']['ou'][0] ?? null);
        $ou = $line !== null ? knli_ou_result($score[0] + $score[1], $line) : null;
        $h = knli_num($o['odds']['mw'][0] ?? null);
        $a = knli_num($o['odds']['mw'][2] ?? null);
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
    usort($rows, fn ($x, $y) => array(knli_keo_rank($x[0]), $x[0]['ts']) <=> array(knli_keo_rank($y[0]), $y[0]['ts']));
    $tr = '';
    foreach (array_slice($rows, 0, $max) as [$m, $score, $line, $ou, $fav]) {
        $tr .= '<tr><td class="knli-kr-when">' . esc_html(knli_time((int) $m['ts'])) . '<small>' . esc_html($m['league_rec']['short'] ?? $m['league_rec']['name'] ?? '') . '</small></td>'
            . '<td class="knli-kr-fixture"><a href="' . esc_url(knli_match_url($m)) . '">' . knli_side($m['home'], 16) . knli_side($m['away'], 16) . '</a></td>'
            . '<td class="knli-kr-tally"><b>' . (int) $score[0] . '</b><b>' . (int) $score[1] . '</b></td>'
            . '<td>' . ($ou ? '<span class="knli-kr-thread">' . esc_html((string) $line) . '</span><span class="knli-badge knli-be-' . $ou[1] . '">' . esc_html($ou[0]) . '</span>' : '—') . '</td>'
            . '<td>' . ($fav ? '<span class="knli-kr-fav">' . esc_html($fav[0]) . ' <i>' . esc_html((string) $fav[1]) . '</i></span><span class="knli-badge knli-be-' . $fav[2][1] . '">' . esc_html($fav[2][0]) . '</span>' : '—') . '</td></tr>';
    }
    $total = count($rows);
    $pct = fn ($n, $of) => $of ? round(100 * $n / $of) : 0;
    $ou_n = $sum['over'] + $sum['under'] + $sum['push'];
    $fav_n = $sum['fw'] + $sum['fd'] + $sum['fl'];
    $stats = '<ul class="knli-kr-measures">'
        . '<li><b>' . $total . '</b><span>Trận có kèo đã đá</span></li>'
        . '<li><b>' . $pct($sum['over'], $ou_n) . '%</b><span>Về Tài (' . $sum['over'] . '/' . $ou_n . ')</span><i style="--w:' . $pct($sum['over'], $ou_n) . '%"></i></li>'
        . '<li><b>' . $pct($sum['under'], $ou_n) . '%</b><span>Về Xỉu (' . $sum['under'] . '/' . $ou_n . ')</span><i style="--w:' . $pct($sum['under'], $ou_n) . '%"></i></li>'
        . '<li><b>' . $pct($sum['fw'], $fav_n) . '%</b><span>Cửa trên thắng (' . $sum['fw'] . '/' . $fav_n . ')</span><i style="--w:' . $pct($sum['fw'], $fav_n) . '%"></i></li></ul>';
    return '<section class="knli-kr knli-slab-quit" aria-labelledby="knli-kr-h"><header class="knli-chapter-lintel"><div><span class="knli-eyebrow">' . esc_html(knli_date_label(knli_today('Y-m-d', -1))) . '</span>'
        . '<h2 id="knli-kr-h">Kết quả đối chiếu kèo hôm qua</h2></div><a class="knli-chapter-others" href="' . esc_url(knli_url('results')) . '">Tất cả kết quả →</a></header>' . $stats
        . '<div class="knli-kr-container"><table class="knli-kr-table"><thead><tr><th>Giờ</th><th>Trận</th><th>Tỷ số</th><th>Tài xỉu</th><th>Cửa trên 1X2</th></tr></thead><tbody>' . $tr . '</tbody></table></div>'
        . '<p class="knli-kr-annotation">Đối chiếu tỷ số với đường tài xỉu và đội có giá 1X2 thấp hơn lúc đóng kèo. Dữ liệu thống kê, không phải gợi ý cá cược.</p></section>';
}


function knli_market_rows(array $pool,string $mk): array {
    return array_values(array_filter($pool,fn($m)=>count(array_filter(array_slice($m['odds'][$mk]??[],0,3),'is_numeric'))===3));
}
function knli_tiles(array $pool,string $mk,int $max=9): void {
    $labels=['ah'=>['Chấp','Chủ','Khách'],'ou'=>['Mốc','Tài','Xỉu'],'mw'=>['Chủ','Hòa','Khách']];
    $rows=array_slice(knli_market_rows($pool,$mk),0,$max);
    if (!$rows) echo knli_empty('Chưa có đủ tỷ lệ cho thị trường này.');
    foreach($rows as $m): ?>
    <a class="knli-slip" href="<?php echo esc_url(knli_match_url($m)); ?>">
        <span class="knli-about"><b><?php echo esc_html($m['league_rec']['name']); ?></b><time><?php echo esc_html(knli_when($m['ts'])); ?></time></span>
        <span class="knli-couple"><?php echo knli_side($m['home'],32).knli_side($m['away'],32); ?></span>
        <span class="knli-quotes"><span><?php foreach($labels[$mk] as $label)echo '<small>'.esc_html($label).'</small>'; ?></span><span class="knli-kb-pricing"><?php echo knli_keo_market($m,$mk); ?></span></span>
    </a>
    <?php endforeach;
}
function knli_distribution(array $pool,string $mk): array {
    $bins=[];
    foreach(knli_market_rows($pool,$mk) as $m)$bins[(string)$m['odds'][$mk][0]][]=$m;
    ksort($bins,SORT_NUMERIC);
    return $bins;
}
function knli_bins(array $bins): void {
    if (!$bins) {echo knli_empty('Chưa có mốc kèo từ API.');return;}
    $peak=max(array_map('count',$bins));
    echo '<nav class="knli-scale" aria-label="Chọn mốc kèo">';
    foreach(array_values($bins) as $i=>$rows){
        echo '<a href="#band-'.$i.'"><strong>'.esc_html(array_keys($bins)[$i]).'</strong><i style="--portion:'.round(100*count($rows)/$peak).'%"></i><span>'.count($rows).' trận</span></a>';
    }
    echo '</nav>';
}
