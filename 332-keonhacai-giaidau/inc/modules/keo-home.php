<?php
defined('ABSPATH') || exit;

add_filter('kngd_api_first_feeds', fn ($feeds) => array_merge($feeds, array_map(fn ($day) => 'odds/' . kngd_today('Ymd', $day) . '.json', array(-1, 1, 2))));

function kngd_keo_pool(): array
{
    static $pool = null;
    return $pool ??= array_merge(kngd_keo_flat(kngd_today('Ymd')), kngd_keo_flat(kngd_today('Ymd', 1)));
}

function kngd_num($v): ?float
{
    return is_numeric($v) ? (float) $v : null;
}

function kngd_when(int $ts): string
{
    $day = kngd_time($ts, 'Ymd');
    $label = $day === kngd_today('Ymd') ? 'Hôm nay' : ($day === kngd_today('Ymd', 1) ? 'Ngày mai' : kngd_time($ts, 'd/m'));
    return $label . ' ' . kngd_time($ts);
}

function kngd_side(array $team, int $size = 18): string
{
    return '<span class="kngd-lateral">' . kngd_img('teams', $team['logo'], 'Logo ' . $team['name'], $size) . '<span>' . esc_html($team['name']) . '</span></span>';
}

function kngd_keo_spot(): string
{
    $pool = array_values(array_filter(kngd_keo_next(), fn ($m) => kngd_num($m['odds']['mw'][0] ?? null) && (int) $m['ts'] > time()));
    if (!$pool) {
        return '';
    }
    $gap = fn ($m) => abs(1 / max(1.01, (float) $m['odds']['mw'][0]) - 1 / max(1.01, (float) ($m['odds']['mw'][2] ?? 0)));
    usort($pool, fn ($a, $b) => array(kngd_keo_rank($a), $gap($a), $a['ts']) <=> array(kngd_keo_rank($b), $gap($b), $b['ts']));
    $m = $pool[0];
    $lg = $m['league_rec'];
    $block = function (string $label, string $mk, array $heads) use ($m) {
        return '<div class="kngd-spot-trading"><b>' . esc_html($label) . '</b><div class="kngd-spot-heads">'
            . implode('', array_map(fn ($h) => '<i>' . esc_html($h) . '</i>', $heads)) . '</div><div class="kngd-kb-trading">' . kngd_keo_market($m, $mk) . '</div></div>';
    };
    return '<article class="kngd-spot" aria-labelledby="kngd-spot-h">'
        . '<header class="kngd-spot-apex"><span class="kngd-eyebrow">Tâm điểm</span><a class="kngd-spot-tourney" href="' . esc_url(kngd_league_url($lg)) . '">' . kngd_img('leagues', $lg['id'], 'Logo ' . $lg['name'], 18) . esc_html($lg['name']) . '</a></header>'
        . '<h2 class="screen-reader-text" id="kngd-spot-h">Trận tâm điểm: ' . esc_html($m['home']['name'] . ' vs ' . $m['away']['name']) . '</h2>'
        . '<a class="kngd-spot-contestbox" href="' . esc_url(kngd_match_url($m)) . '">'
        . '<span class="kngd-spot-crew">' . kngd_img('teams', $m['home']['logo'], 'Logo ' . $m['home']['name'], 56) . '<b>' . esc_html($m['home']['name']) . '</b></span>'
        . '<span class="kngd-spot-between"><time datetime="' . esc_attr(gmdate('c', (int) $m['ts'])) . '">' . esc_html(kngd_when((int) $m['ts'])) . '</time>'
        . '<span class="kngd-countdown" data-countdown="' . (int) $m['ts'] . '" aria-label="Thời gian đến giờ bóng lăn"></span></span>'
        . '<span class="kngd-spot-crew">' . kngd_img('teams', $m['away']['logo'], 'Logo ' . $m['away']['name'], 56) . '<b>' . esc_html($m['away']['name']) . '</b></span></a>'
        . '<div class="kngd-spot-mks">' . $block('Tài xỉu', 'ou', array('Kèo', 'Tài', 'Xỉu')) . $block('1X2', 'mw', array('1', 'X', '2')) . $block('Châu Á', 'ah', array('Kèo', 'Chủ', 'Khách')) . '</div>'
        . '</article>';
}

function kngd_live_strip(int $max = 14): string
{
    $live = kngd_match_feed('live.json');
    if (is_wp_error($live)) {
        return '';
    }
    $rows = array_values(array_filter($live['matches'], fn ($m) => in_array(kngd_state($m), array('live', 'ht'), true)));
    if (!$rows) {
        return '';
    }
    usort($rows, fn ($a, $b) => array(!$a['hot'], $a['ts']) <=> array(!$b['hot'], $b['ts']));
    $html = '';
    foreach (array_slice($rows, 0, $max) as $m) {
        $score = kngd_score($m) ?? array(0, 0);
        $state = kngd_state($m);
        $html .= sprintf(
            '<a class="kngd-livechip kngd-so-%1$s" href="%2$s" data-mid="%3$d" data-ts="%4$d" data-state="%1$s"><b class="kngd-livechip-min" data-status>%5$s</b>'
            . '<span class="kngd-livechip-t">%6$s</span><span class="kngd-livechip-s" data-score><b>%7$d</b><i>-</i><b>%8$d</b></span><span class="kngd-livechip-t">%9$s</span></a>',
            esc_attr($state),
            esc_url(kngd_match_url($m)),
            (int) $m['id'],
            (int) $m['ts'],
            esc_html(kngd_status_label($m)),
            esc_html($m['home']['name']),
            (int) $score[0],
            (int) $score[1],
            esc_html($m['away']['name'])
        );
    }
    return '<section class="kngd-onlive" data-live-date="live" aria-labelledby="kngd-live-h"><header class="kngd-onlive-lintel"><span class="kngd-bullet" aria-hidden="true"></span>'
        . '<h2 id="kngd-live-h">Đang diễn ra <small>' . count($rows) . ' trận</small></h2><a href="' . esc_url(kngd_url('live')) . '">Tỷ số trực tuyến →</a></header>'
        . '<div class="kngd-onlive-track">' . $html . '</div></section>';
}

function kngd_insight_card(string $eyebrow, string $title, string $hint, array $rows): string
{
    if (!$rows) {
        return '';
    }
    $li = '';
    foreach ($rows as $i => [$m, $value]) {
        $li .= '<li><a href="' . esc_url(kngd_match_url($m)) . '"><span class="kngd-ins-n">' . ($i + 1) . '</span><span class="kngd-ins-m"><b>'
            . esc_html($m['home']['name']) . ' – ' . esc_html($m['away']['name']) . '</b><small>' . esc_html(kngd_when((int) $m['ts']) . ' · ' . ($m['league_rec']['name'] ?? '')) . '</small></span>'
            . '<span class="kngd-ins-v">' . $value . '</span></a></li>';
    }
    return '<article class="kngd-ins"><header><span class="kngd-eyebrow">' . esc_html($eyebrow) . '</span><h3>' . esc_html($title) . '</h3><p>' . esc_html($hint) . '</p></header><ol>' . $li . '</ol></article>';
}

function kngd_insights(int $n = 6): string
{
    $pool = kngd_keo_pool();
    if (!$pool) {
        return '';
    }
    $moves = array();
    foreach ($pool as $m) {
        $best = null;
        foreach (array(0 => 'Chủ', 1 => 'Hòa', 2 => 'Khách') as $i => $side) {
            $now = kngd_num($m['odds']['mw'][$i] ?? null);
            $was = kngd_num($m['open']['mw'][$i] ?? null);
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
    $moves = array_map(fn ($x) => array($x[0], '<i class="kngd-ins-lateral">' . esc_html($x[1][1]) . '</i><span class="kngd-chip kngd-so-' . ($x[1][0] > 0 ? 'up' : 'down') . '">'
        . esc_html($x[1][2] . ' → ' . $x[1][3]) . ' ' . ($x[1][0] > 0 ? '▲' : '▼') . '</span>'), array_slice($moves, 0, $n));

    $goals = array_values(array_filter($pool, fn ($m) => kngd_num($m['odds']['ou'][0] ?? null) !== null));
    usort($goals, fn ($a, $b) => (float) $b['odds']['ou'][0] <=> (float) $a['odds']['ou'][0]);
    $goals = array_map(fn ($m) => array($m, '<i class="kngd-ins-lateral">Mốc · giá Tài</i><span class="kngd-ins-strand"><span class="kngd-chip kngd-so-gold">' . esc_html((string) $m['odds']['ou'][0]) . '</span>' . kngd_keo_cell((string) ($m['odds']['ou'][1] ?? ''), (float) $m['odds']['ou'][0] === (float) ($m['open']['ou'][0] ?? 0) ? (string) ($m['open']['ou'][1] ?? '') : null) . '</span>'), array_slice($goals, 0, $n));

    $fav = array();
    foreach ($pool as $m) {
        $h = kngd_num($m['odds']['mw'][0] ?? null);
        $a = kngd_num($m['odds']['mw'][2] ?? null);
        if ($h && $a) {
            $i = $h <= $a ? 0 : 2;
            $fav[] = array($m, min($h, $a), $m[$i ? 'away' : 'home']['name'], (string) ($m['open']['mw'][$i] ?? ''));
        }
    }
    usort($fav, fn ($x, $y) => $x[1] <=> $y[1]);
    $fav = array_map(fn ($x) => array($x[0], '<i class="kngd-ins-lateral">' . esc_html($x[2]) . '</i>' . kngd_keo_cell((string) $x[1], $x[3])), array_slice($fav, 0, $n));

    $cards = kngd_insight_card('Biến động', 'Giá 1X2 thay đổi mạnh nhất', 'So với giá mở cửa, hôm nay và ngày mai.', $moves)
        . kngd_insight_card('Bàn thắng', 'Đường tài xỉu cao nhất', 'Nhà cái kỳ vọng nhiều bàn thắng nhất.', $goals)
        . kngd_insight_card('Cửa trên', 'Đội được đánh giá cao nhất', 'Giá thắng 1X2 thấp nhất của chủ hoặc khách.', $fav);
    return $cards === '' ? '' : '<section class="kngd-insights" aria-label="Phân tích tỷ lệ kèo">' . $cards . '</section>';
}

function kngd_league_odds(int $per = 8): string
{
    $by = array();
    foreach (array(0, 1, 2) as $d) {
        foreach (kngd_keo_flat(kngd_today('Ymd', $d)) as $m) {
            if (kngd_keo_rank($m) < 12) {
                $by[(int) $m['league_rec']['id']][] = $m;
            }
        }
    }
    if (!$by) {
        return '';
    }
    uksort($by, fn ($a, $b) => kngd_keo_rank(array('league_rec' => array('id' => $a))) <=> kngd_keo_rank(array('league_rec' => array('id' => $b))));
    $tabs = $panes = '';
    $first = true;
    foreach ($by as $id => $rows) {
        usort($rows, fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $lg = $rows[0]['league_rec'];
        $key = 'lg-' . $id;
        $tabs .= '<button type="button" role="tab" id="kngd-tab-' . $key . '" aria-controls="kngd-pane-' . $key . '" aria-selected="' . ($first ? 'true' : 'false') . '"' . ($first ? '' : ' tabindex="-1"') . '>'
            . kngd_img('leagues', $id, 'Logo ' . $lg['name'], 18) . '<span>' . esc_html($lg['short'] ?? $lg['name']) . '</span><small>' . count($rows) . '</small></button>';
        $list = '';
        foreach (array_slice($rows, 0, $per) as $m) {
            $list .= '<a class="kngd-lo-strand" href="' . esc_url(kngd_match_url($m)) . '"><span class="kngd-lo-moment">' . esc_html(kngd_when((int) $m['ts'])) . '</span>'
                . '<span class="kngd-lo-rivals">' . kngd_side($m['home']) . kngd_side($m['away']) . '</span>'
                . '<span class="kngd-lo-trading" data-l="Tài xỉu">' . kngd_keo_market($m, 'ou') . '</span>'
                . '<span class="kngd-lo-trading" data-l="1X2">' . kngd_keo_market($m, 'mw') . '</span>'
                . '<span class="kngd-lo-trading" data-l="Châu Á">' . kngd_keo_market($m, 'ah') . '</span></a>';
        }
        $panes .= '<div class="kngd-lo-pane" role="tabpanel" id="kngd-pane-' . $key . '" aria-labelledby="kngd-tab-' . $key . '"' . ($first ? '' : ' hidden') . '>'
            . '<div class="kngd-lo-lintel" aria-hidden="true"><span>Giờ</span><span>Trận</span><span>Tài xỉu</span><span>1X2</span><span>Châu Á</span></div>' . $list
            . '<a class="kngd-lo-further" href="' . esc_url(kngd_league_url($lg)) . '">Lịch, BXH, thống kê ' . esc_html($lg['name']) . ' →</a></div>';
        $first = false;
    }
    return '<section class="kngd-lo kngd-tile-leave" aria-labelledby="kngd-lo-h"><header class="kngd-sector-lintel"><div><span class="kngd-eyebrow">3 ngày tới</span><h2 id="kngd-lo-h">Kèo các giải lớn</h2></div></header>'
        . '<div class="kngd-lo-tabrow" role="tablist" aria-label="Giải đấu" data-tabs>' . $tabs . '</div>' . $panes . '</section>';
}

function kngd_ou_result(int $goals, float $line): array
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

function kngd_keo_results(int $max = 12): string
{
    $ymd = kngd_today('Ymd', -1);
    $feed = kngd_match_feed('fixtures/' . $ymd . '.json');
    if (is_wp_error($feed)) {
        return '';
    }
    $odds = array();
    foreach (kngd_keo_flat($ymd, false) as $m) {
        $odds[(int) $m['id']] = $m;
    }
    $rows = array();
    $sum = array('over' => 0, 'under' => 0, 'push' => 0, 'fw' => 0, 'fd' => 0, 'fl' => 0);
    foreach ($feed['matches'] as $m) {
        $o = $odds[(int) $m['id']] ?? null;
        $score = kngd_state($m) === 'done' ? kngd_score($m) : null;
        if (!$o || !$score) {
            continue;
        }
        $line = kngd_num($o['odds']['ou'][0] ?? null);
        $ou = $line !== null ? kngd_ou_result($score[0] + $score[1], $line) : null;
        $h = kngd_num($o['odds']['mw'][0] ?? null);
        $a = kngd_num($o['odds']['mw'][2] ?? null);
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
    usort($rows, fn ($x, $y) => array(kngd_keo_rank($x[0]), $x[0]['ts']) <=> array(kngd_keo_rank($y[0]), $y[0]['ts']));
    $tr = '';
    foreach (array_slice($rows, 0, $max) as [$m, $score, $line, $ou, $fav]) {
        $tr .= '<tr><td class="kngd-kr-moment">' . esc_html(kngd_time((int) $m['ts'])) . '<small>' . esc_html($m['league_rec']['short'] ?? $m['league_rec']['name'] ?? '') . '</small></td>'
            . '<td class="kngd-kr-contestbox"><a href="' . esc_url(kngd_match_url($m)) . '">' . kngd_side($m['home'], 16) . kngd_side($m['away'], 16) . '</a></td>'
            . '<td class="kngd-kr-result"><b>' . (int) $score[0] . '</b><b>' . (int) $score[1] . '</b></td>'
            . '<td>' . ($ou ? '<span class="kngd-kr-stroke">' . esc_html((string) $line) . '</span><span class="kngd-badge kngd-so-' . $ou[1] . '">' . esc_html($ou[0]) . '</span>' : '—') . '</td>'
            . '<td>' . ($fav ? '<span class="kngd-kr-fav">' . esc_html($fav[0]) . ' <i>' . esc_html((string) $fav[1]) . '</i></span><span class="kngd-badge kngd-so-' . $fav[2][1] . '">' . esc_html($fav[2][0]) . '</span>' : '—') . '</td></tr>';
    }
    $total = count($rows);
    $pct = fn ($n, $of) => $of ? round(100 * $n / $of) : 0;
    $ou_n = $sum['over'] + $sum['under'] + $sum['push'];
    $fav_n = $sum['fw'] + $sum['fd'] + $sum['fl'];
    $stats = '<ul class="kngd-kr-statset">'
        . '<li><b>' . $total . '</b><span>Trận có kèo đã đá</span></li>'
        . '<li><b>' . $pct($sum['over'], $ou_n) . '%</b><span>Về Tài (' . $sum['over'] . '/' . $ou_n . ')</span><i style="--w:' . $pct($sum['over'], $ou_n) . '%"></i></li>'
        . '<li><b>' . $pct($sum['under'], $ou_n) . '%</b><span>Về Xỉu (' . $sum['under'] . '/' . $ou_n . ')</span><i style="--w:' . $pct($sum['under'], $ou_n) . '%"></i></li>'
        . '<li><b>' . $pct($sum['fw'], $fav_n) . '%</b><span>Cửa trên thắng (' . $sum['fw'] . '/' . $fav_n . ')</span><i style="--w:' . $pct($sum['fw'], $fav_n) . '%"></i></li></ul>';
    return '<section class="kngd-kr kngd-tile-leave" aria-labelledby="kngd-kr-h"><header class="kngd-sector-lintel"><div><span class="kngd-eyebrow">' . esc_html(kngd_date_label(kngd_today('Y-m-d', -1))) . '</span>'
        . '<h2 id="kngd-kr-h">Kết quả đối chiếu kèo hôm qua</h2></div><a class="kngd-sector-further" href="' . esc_url(kngd_url('results')) . '">Tất cả kết quả →</a></header>' . $stats
        . '<div class="kngd-kr-outer"><table class="kngd-kr-table"><thead><tr><th>Giờ</th><th>Trận</th><th>Tỷ số</th><th>Tài xỉu</th><th>Cửa trên 1X2</th></tr></thead><tbody>' . $tr . '</tbody></table></div>'
        . '<p class="kngd-kr-annotation">Đối chiếu tỷ số với đường tài xỉu và đội có giá 1X2 thấp hơn lúc đóng kèo. Dữ liệu thống kê, không phải gợi ý cá cược.</p></section>';
}


function kngd_market_rows(array $pool,string $mk): array {
    return array_values(array_filter($pool,fn($m)=>count(array_filter(array_slice($m['odds'][$mk]??[],0,3),'is_numeric'))===3));
}
function kngd_tiles(array $pool,string $mk,int $max=9): void {
    $labels=['ah'=>['Chấp','Chủ','Khách'],'ou'=>['Mốc','Tài','Xỉu'],'mw'=>['Chủ','Hòa','Khách']];
    $rows=array_slice(kngd_market_rows($pool,$mk),0,$max);
    if (!$rows) echo kngd_empty('Chưa có đủ tỷ lệ cho thị trường này.');
    foreach($rows as $m): ?>
    <a class="kngd-slip" href="<?php echo esc_url(kngd_match_url($m)); ?>">
        <span class="kngd-data"><b><?php echo esc_html($m['league_rec']['name']); ?></b><time><?php echo esc_html(kngd_when($m['ts'])); ?></time></span>
        <span class="kngd-twin"><?php echo kngd_side($m['home'],32).kngd_side($m['away'],32); ?></span>
        <span class="kngd-quotes"><span><?php foreach($labels[$mk] as $label)echo '<small>'.esc_html($label).'</small>'; ?></span><span class="kngd-kb-trading"><?php echo kngd_keo_market($m,$mk); ?></span></span>
    </a>
    <?php endforeach;
}
function kngd_distribution(array $pool,string $mk): array {
    $bins=[];
    foreach(kngd_market_rows($pool,$mk) as $m)$bins[(string)$m['odds'][$mk][0]][]=$m;
    ksort($bins,SORT_NUMERIC);
    return $bins;
}
function kngd_bins(array $bins): void {
    if (!$bins) {echo kngd_empty('Chưa có mốc kèo từ API.');return;}
    $peak=max(array_map('count',$bins));
    echo '<nav class="kngd-scale" aria-label="Chọn mốc kèo">';
    foreach(array_values($bins) as $i=>$rows){
        echo '<a href="#band-'.$i.'"><strong>'.esc_html(array_keys($bins)[$i]).'</strong><i style="--portion:'.round(100*count($rows)/$peak).'%"></i><span>'.count($rows).' trận</span></a>';
    }
    echo '</nav>';
}
