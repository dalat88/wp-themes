<?php
defined('ABSPATH') || exit;

add_filter('knou_api_first_feeds', fn ($feeds) => array_merge($feeds, array_map(fn ($day) => 'odds/' . knou_today('Ymd', $day) . '.json', array(-1, 1, 2))));

function knou_keo_pool(): array
{
    static $pool = null;
    return $pool ??= array_merge(knou_keo_flat(knou_today('Ymd')), knou_keo_flat(knou_today('Ymd', 1)));
}

function knou_num($v): ?float
{
    return is_numeric($v) ? (float) $v : null;
}

function knou_when(int $ts): string
{
    $day = knou_time($ts, 'Ymd');
    $label = $day === knou_today('Ymd') ? 'Hôm nay' : ($day === knou_today('Ymd', 1) ? 'Ngày mai' : knou_time($ts, 'd/m'));
    return $label . ' ' . knou_time($ts);
}

function knou_side(array $team, int $size = 18): string
{
    return '<span class="knou-sidepart">' . knou_img('teams', $team['logo'], 'Logo ' . $team['name'], $size) . '<span>' . esc_html($team['name']) . '</span></span>';
}

function knou_keo_spot(): string
{
    $pool = array_values(array_filter(knou_keo_next(), fn ($m) => knou_num($m['odds']['mw'][0] ?? null) && (int) $m['ts'] > time()));
    if (!$pool) {
        return '';
    }
    $gap = fn ($m) => abs(1 / max(1.01, (float) $m['odds']['mw'][0]) - 1 / max(1.01, (float) ($m['odds']['mw'][2] ?? 0)));
    usort($pool, fn ($a, $b) => array(knou_keo_rank($a), $gap($a), $a['ts']) <=> array(knou_keo_rank($b), $gap($b), $b['ts']));
    $m = $pool[0];
    $lg = $m['league_rec'];
    $block = function (string $label, string $mk, array $heads) use ($m) {
        return '<div class="knou-spot-trading"><b>' . esc_html($label) . '</b><div class="knou-spot-heads">'
            . implode('', array_map(fn ($h) => '<i>' . esc_html($h) . '</i>', $heads)) . '</div><div class="knou-kb-trading">' . knou_keo_market($m, $mk) . '</div></div>';
    };
    return '<article class="knou-spot" aria-labelledby="knou-spot-h">'
        . '<header class="knou-spot-summit"><span class="knou-eyebrow">Tâm điểm</span><a class="knou-spot-comp" href="' . esc_url(knou_league_url($lg)) . '">' . knou_img('leagues', $lg['id'], 'Logo ' . $lg['name'], 18) . esc_html($lg['name']) . '</a></header>'
        . '<h2 class="screen-reader-text" id="knou-spot-h">Trận tâm điểm: ' . esc_html($m['home']['name'] . ' vs ' . $m['away']['name']) . '</h2>'
        . '<a class="knou-spot-tie" href="' . esc_url(knou_match_url($m)) . '">'
        . '<span class="knou-spot-squad">' . knou_img('teams', $m['home']['logo'], 'Logo ' . $m['home']['name'], 56) . '<b>' . esc_html($m['home']['name']) . '</b></span>'
        . '<span class="knou-spot-between"><time datetime="' . esc_attr(gmdate('c', (int) $m['ts'])) . '">' . esc_html(knou_when((int) $m['ts'])) . '</time>'
        . '<span class="knou-countdown" data-countdown="' . (int) $m['ts'] . '" aria-label="Thời gian đến giờ bóng lăn"></span></span>'
        . '<span class="knou-spot-squad">' . knou_img('teams', $m['away']['logo'], 'Logo ' . $m['away']['name'], 56) . '<b>' . esc_html($m['away']['name']) . '</b></span></a>'
        . '<div class="knou-spot-mks">' . $block('Tài xỉu', 'ou', array('Kèo', 'Tài', 'Xỉu')) . $block('1X2', 'mw', array('1', 'X', '2')) . $block('Châu Á', 'ah', array('Kèo', 'Chủ', 'Khách')) . '</div>'
        . '</article>';
}

function knou_live_strip(int $max = 14): string
{
    $live = knou_match_feed('live.json');
    if (is_wp_error($live)) {
        return '';
    }
    $rows = array_values(array_filter($live['matches'], fn ($m) => in_array(knou_state($m), array('live', 'ht'), true)));
    if (!$rows) {
        return '';
    }
    usort($rows, fn ($a, $b) => array(!$a['hot'], $a['ts']) <=> array(!$b['hot'], $b['ts']));
    $html = '';
    foreach (array_slice($rows, 0, $max) as $m) {
        $score = knou_score($m) ?? array(0, 0);
        $state = knou_state($m);
        $html .= sprintf(
            '<a class="knou-livechip knou-at-%1$s" href="%2$s" data-mid="%3$d" data-ts="%4$d" data-state="%1$s"><b class="knou-livechip-min" data-status>%5$s</b>'
            . '<span class="knou-livechip-t">%6$s</span><span class="knou-livechip-s" data-score><b>%7$d</b><i>-</i><b>%8$d</b></span><span class="knou-livechip-t">%9$s</span></a>',
            esc_attr($state),
            esc_url(knou_match_url($m)),
            (int) $m['id'],
            (int) $m['ts'],
            esc_html(knou_status_label($m)),
            esc_html($m['home']['name']),
            (int) $score[0],
            (int) $score[1],
            esc_html($m['away']['name'])
        );
    }
    return '<section class="knou-onlive" data-live-date="live" aria-labelledby="knou-live-h"><header class="knou-onlive-frontline"><span class="knou-pin" aria-hidden="true"></span>'
        . '<h2 id="knou-live-h">Đang diễn ra <small>' . count($rows) . ' trận</small></h2><a href="' . esc_url(knou_url('live')) . '">Tỷ số trực tuyến →</a></header>'
        . '<div class="knou-onlive-track">' . $html . '</div></section>';
}

function knou_insight_card(string $eyebrow, string $title, string $hint, array $rows): string
{
    if (!$rows) {
        return '';
    }
    $li = '';
    foreach ($rows as $i => [$m, $value]) {
        $li .= '<li><a href="' . esc_url(knou_match_url($m)) . '"><span class="knou-ins-n">' . ($i + 1) . '</span><span class="knou-ins-m"><b>'
            . esc_html($m['home']['name']) . ' – ' . esc_html($m['away']['name']) . '</b><small>' . esc_html(knou_when((int) $m['ts']) . ' · ' . ($m['league_rec']['name'] ?? '')) . '</small></span>'
            . '<span class="knou-ins-v">' . $value . '</span></a></li>';
    }
    return '<article class="knou-ins"><header><span class="knou-eyebrow">' . esc_html($eyebrow) . '</span><h3>' . esc_html($title) . '</h3><p>' . esc_html($hint) . '</p></header><ol>' . $li . '</ol></article>';
}

function knou_insights(int $n = 6): string
{
    $pool = knou_keo_pool();
    if (!$pool) {
        return '';
    }
    $moves = array();
    foreach ($pool as $m) {
        $best = null;
        foreach (array(0 => 'Chủ', 1 => 'Hòa', 2 => 'Khách') as $i => $side) {
            $now = knou_num($m['odds']['mw'][$i] ?? null);
            $was = knou_num($m['open']['mw'][$i] ?? null);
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
    $moves = array_map(fn ($x) => array($x[0], '<i class="knou-ins-sidepart">' . esc_html($x[1][1]) . '</i><span class="knou-chip knou-at-' . ($x[1][0] > 0 ? 'up' : 'down') . '">'
        . esc_html($x[1][2] . ' → ' . $x[1][3]) . ' ' . ($x[1][0] > 0 ? '▲' : '▼') . '</span>'), array_slice($moves, 0, $n));

    $goals = array_values(array_filter($pool, fn ($m) => knou_num($m['odds']['ou'][0] ?? null) !== null));
    usort($goals, fn ($a, $b) => (float) $b['odds']['ou'][0] <=> (float) $a['odds']['ou'][0]);
    $goals = array_map(fn ($m) => array($m, '<i class="knou-ins-sidepart">Mốc · giá Tài</i><span class="knou-ins-rowline"><span class="knou-chip knou-at-gold">' . esc_html((string) $m['odds']['ou'][0]) . '</span>' . knou_keo_cell((string) ($m['odds']['ou'][1] ?? ''), (float) $m['odds']['ou'][0] === (float) ($m['open']['ou'][0] ?? 0) ? (string) ($m['open']['ou'][1] ?? '') : null) . '</span>'), array_slice($goals, 0, $n));

    $fav = array();
    foreach ($pool as $m) {
        $h = knou_num($m['odds']['mw'][0] ?? null);
        $a = knou_num($m['odds']['mw'][2] ?? null);
        if ($h && $a) {
            $i = $h <= $a ? 0 : 2;
            $fav[] = array($m, min($h, $a), $m[$i ? 'away' : 'home']['name'], (string) ($m['open']['mw'][$i] ?? ''));
        }
    }
    usort($fav, fn ($x, $y) => $x[1] <=> $y[1]);
    $fav = array_map(fn ($x) => array($x[0], '<i class="knou-ins-sidepart">' . esc_html($x[2]) . '</i>' . knou_keo_cell((string) $x[1], $x[3])), array_slice($fav, 0, $n));

    $cards = knou_insight_card('Biến động', 'Giá 1X2 thay đổi mạnh nhất', 'So với giá mở cửa, hôm nay và ngày mai.', $moves)
        . knou_insight_card('Bàn thắng', 'Đường tài xỉu cao nhất', 'Nhà cái kỳ vọng nhiều bàn thắng nhất.', $goals)
        . knou_insight_card('Cửa trên', 'Đội được đánh giá cao nhất', 'Giá thắng 1X2 thấp nhất của chủ hoặc khách.', $fav);
    return $cards === '' ? '' : '<section class="knou-insights" aria-label="Phân tích tỷ lệ kèo">' . $cards . '</section>';
}

function knou_league_odds(int $per = 8): string
{
    $by = array();
    foreach (array(0, 1, 2) as $d) {
        foreach (knou_keo_flat(knou_today('Ymd', $d)) as $m) {
            if (knou_keo_rank($m) < 12) {
                $by[(int) $m['league_rec']['id']][] = $m;
            }
        }
    }
    if (!$by) {
        return '';
    }
    uksort($by, fn ($a, $b) => knou_keo_rank(array('league_rec' => array('id' => $a))) <=> knou_keo_rank(array('league_rec' => array('id' => $b))));
    $tabs = $panes = '';
    $first = true;
    foreach ($by as $id => $rows) {
        usort($rows, fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $lg = $rows[0]['league_rec'];
        $key = 'lg-' . $id;
        $tabs .= '<button type="button" role="tab" id="knou-tab-' . $key . '" aria-controls="knou-pane-' . $key . '" aria-selected="' . ($first ? 'true' : 'false') . '"' . ($first ? '' : ' tabindex="-1"') . '>'
            . knou_img('leagues', $id, 'Logo ' . $lg['name'], 18) . '<span>' . esc_html($lg['short'] ?? $lg['name']) . '</span><small>' . count($rows) . '</small></button>';
        $list = '';
        foreach (array_slice($rows, 0, $per) as $m) {
            $list .= '<a class="knou-lo-rowline" href="' . esc_url(knou_match_url($m)) . '"><span class="knou-lo-clock">' . esc_html(knou_when((int) $m['ts'])) . '</span>'
                . '<span class="knou-lo-squads">' . knou_side($m['home']) . knou_side($m['away']) . '</span>'
                . '<span class="knou-lo-trading" data-l="Tài xỉu">' . knou_keo_market($m, 'ou') . '</span>'
                . '<span class="knou-lo-trading" data-l="1X2">' . knou_keo_market($m, 'mw') . '</span>'
                . '<span class="knou-lo-trading" data-l="Châu Á">' . knou_keo_market($m, 'ah') . '</span></a>';
        }
        $panes .= '<div class="knou-lo-pane" role="tabpanel" id="knou-pane-' . $key . '" aria-labelledby="knou-tab-' . $key . '"' . ($first ? '' : ' hidden') . '>'
            . '<div class="knou-lo-frontline" aria-hidden="true"><span>Giờ</span><span>Trận</span><span>Tài xỉu</span><span>1X2</span><span>Châu Á</span></div>' . $list
            . '<a class="knou-lo-others" href="' . esc_url(knou_league_url($lg)) . '">Lịch, BXH, thống kê ' . esc_html($lg['name']) . ' →</a></div>';
        $first = false;
    }
    return '<section class="knou-lo knou-tablet-quit" aria-labelledby="knou-lo-h"><header class="knou-section-frontline"><div><span class="knou-eyebrow">3 ngày tới</span><h2 id="knou-lo-h">Kèo các giải lớn</h2></div></header>'
        . '<div class="knou-lo-switches" role="tablist" aria-label="Giải đấu" data-tabs>' . $tabs . '</div>' . $panes . '</section>';
}

function knou_ou_result(int $goals, float $line): array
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

function knou_keo_results(int $max = 12): string
{
    $ymd = knou_today('Ymd', -1);
    $feed = knou_match_feed('fixtures/' . $ymd . '.json');
    if (is_wp_error($feed)) {
        return '';
    }
    $odds = array();
    foreach (knou_keo_flat($ymd, false) as $m) {
        $odds[(int) $m['id']] = $m;
    }
    $rows = array();
    $sum = array('over' => 0, 'under' => 0, 'push' => 0, 'fw' => 0, 'fd' => 0, 'fl' => 0);
    foreach ($feed['matches'] as $m) {
        $o = $odds[(int) $m['id']] ?? null;
        $score = knou_state($m) === 'done' ? knou_score($m) : null;
        if (!$o || !$score) {
            continue;
        }
        $line = knou_num($o['odds']['ou'][0] ?? null);
        $ou = $line !== null ? knou_ou_result($score[0] + $score[1], $line) : null;
        $h = knou_num($o['odds']['mw'][0] ?? null);
        $a = knou_num($o['odds']['mw'][2] ?? null);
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
    usort($rows, fn ($x, $y) => array(knou_keo_rank($x[0]), $x[0]['ts']) <=> array(knou_keo_rank($y[0]), $y[0]['ts']));
    $tr = '';
    foreach (array_slice($rows, 0, $max) as [$m, $score, $line, $ou, $fav]) {
        $tr .= '<tr><td class="knou-kr-clock">' . esc_html(knou_time((int) $m['ts'])) . '<small>' . esc_html($m['league_rec']['short'] ?? $m['league_rec']['name'] ?? '') . '</small></td>'
            . '<td class="knou-kr-tie"><a href="' . esc_url(knou_match_url($m)) . '">' . knou_side($m['home'], 16) . knou_side($m['away'], 16) . '</a></td>'
            . '<td class="knou-kr-goals"><b>' . (int) $score[0] . '</b><b>' . (int) $score[1] . '</b></td>'
            . '<td>' . ($ou ? '<span class="knou-kr-wire">' . esc_html((string) $line) . '</span><span class="knou-badge knou-at-' . $ou[1] . '">' . esc_html($ou[0]) . '</span>' : '—') . '</td>'
            . '<td>' . ($fav ? '<span class="knou-kr-fav">' . esc_html($fav[0]) . ' <i>' . esc_html((string) $fav[1]) . '</i></span><span class="knou-badge knou-at-' . $fav[2][1] . '">' . esc_html($fav[2][0]) . '</span>' : '—') . '</td></tr>';
    }
    $total = count($rows);
    $pct = fn ($n, $of) => $of ? round(100 * $n / $of) : 0;
    $ou_n = $sum['over'] + $sum['under'] + $sum['push'];
    $fav_n = $sum['fw'] + $sum['fd'] + $sum['fl'];
    $stats = '<ul class="knou-kr-measures">'
        . '<li><b>' . $total . '</b><span>Trận có kèo đã đá</span></li>'
        . '<li><b>' . $pct($sum['over'], $ou_n) . '%</b><span>Về Tài (' . $sum['over'] . '/' . $ou_n . ')</span><i style="--w:' . $pct($sum['over'], $ou_n) . '%"></i></li>'
        . '<li><b>' . $pct($sum['under'], $ou_n) . '%</b><span>Về Xỉu (' . $sum['under'] . '/' . $ou_n . ')</span><i style="--w:' . $pct($sum['under'], $ou_n) . '%"></i></li>'
        . '<li><b>' . $pct($sum['fw'], $fav_n) . '%</b><span>Cửa trên thắng (' . $sum['fw'] . '/' . $fav_n . ')</span><i style="--w:' . $pct($sum['fw'], $fav_n) . '%"></i></li></ul>';
    return '<section class="knou-kr knou-tablet-quit" aria-labelledby="knou-kr-h"><header class="knou-section-frontline"><div><span class="knou-eyebrow">' . esc_html(knou_date_label(knou_today('Y-m-d', -1))) . '</span>'
        . '<h2 id="knou-kr-h">Kết quả đối chiếu kèo hôm qua</h2></div><a class="knou-section-others" href="' . esc_url(knou_url('results')) . '">Tất cả kết quả →</a></header>' . $stats
        . '<div class="knou-kr-container"><table class="knou-kr-table"><thead><tr><th>Giờ</th><th>Trận</th><th>Tỷ số</th><th>Tài xỉu</th><th>Cửa trên 1X2</th></tr></thead><tbody>' . $tr . '</tbody></table></div>'
        . '<p class="knou-kr-footnote">Đối chiếu tỷ số với đường tài xỉu và đội có giá 1X2 thấp hơn lúc đóng kèo. Dữ liệu thống kê, không phải gợi ý cá cược.</p></section>';
}


function knou_market_rows(array $pool,string $mk): array {
    return array_values(array_filter($pool,fn($m)=>count(array_filter(array_slice($m['odds'][$mk]??[],0,3),'is_numeric'))===3));
}
function knou_tiles(array $pool,string $mk,int $max=9): void {
    $labels=['ah'=>['Chấp','Chủ','Khách'],'ou'=>['Mốc','Tài','Xỉu'],'mw'=>['Chủ','Hòa','Khách']];
    $rows=array_slice(knou_market_rows($pool,$mk),0,$max);
    if (!$rows) echo knou_empty('Chưa có đủ tỷ lệ cho thị trường này.');
    foreach($rows as $m): ?>
    <a class="knou-slip" href="<?php echo esc_url(knou_match_url($m)); ?>">
        <span class="knou-particulars"><b><?php echo esc_html($m['league_rec']['name']); ?></b><time><?php echo esc_html(knou_when($m['ts'])); ?></time></span>
        <span class="knou-couple"><?php echo knou_side($m['home'],32).knou_side($m['away'],32); ?></span>
        <span class="knou-quotes"><span><?php foreach($labels[$mk] as $label)echo '<small>'.esc_html($label).'</small>'; ?></span><span class="knou-kb-trading"><?php echo knou_keo_market($m,$mk); ?></span></span>
    </a>
    <?php endforeach;
}
