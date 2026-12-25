<?php
defined('ABSPATH') || exit;

add_filter('knlv_api_first_feeds', fn ($feeds) => array_merge($feeds, array_map(fn ($day) => 'odds/' . knlv_today('Ymd', $day) . '.json', array(-1, 1, 2))));

function knlv_keo_pool(): array
{
    static $pool = null;
    return $pool ??= array_merge(knlv_keo_flat(knlv_today('Ymd')), knlv_keo_flat(knlv_today('Ymd', 1)));
}

function knlv_num($v): ?float
{
    return is_numeric($v) ? (float) $v : null;
}

function knlv_when(int $ts): string
{
    $day = knlv_time($ts, 'Ymd');
    $label = $day === knlv_today('Ymd') ? 'Hôm nay' : ($day === knlv_today('Ymd', 1) ? 'Ngày mai' : knlv_time($ts, 'd/m'));
    return $label . ' ' . knlv_time($ts);
}

function knlv_side(array $team, int $size = 18): string
{
    return '<span class="knlv-lateral">' . knlv_img('teams', $team['logo'], 'Logo ' . $team['name'], $size) . '<span>' . esc_html($team['name']) . '</span></span>';
}

function knlv_keo_spot(): string
{
    $pool = array_values(array_filter(knlv_keo_next(), fn ($m) => knlv_num($m['odds']['mw'][0] ?? null) && (int) $m['ts'] > time()));
    if (!$pool) {
        return '';
    }
    $gap = fn ($m) => abs(1 / max(1.01, (float) $m['odds']['mw'][0]) - 1 / max(1.01, (float) ($m['odds']['mw'][2] ?? 0)));
    usort($pool, fn ($a, $b) => array(knlv_keo_rank($a), $gap($a), $a['ts']) <=> array(knlv_keo_rank($b), $gap($b), $b['ts']));
    $m = $pool[0];
    $lg = $m['league_rec'];
    $block = function (string $label, string $mk, array $heads) use ($m) {
        return '<div class="knlv-spot-bazaar"><b>' . esc_html($label) . '</b><div class="knlv-spot-heads">'
            . implode('', array_map(fn ($h) => '<i>' . esc_html($h) . '</i>', $heads)) . '</div><div class="knlv-kb-bazaar">' . knlv_keo_market($m, $mk) . '</div></div>';
    };
    return '<article class="knlv-spot" aria-labelledby="knlv-spot-h">'
        . '<header class="knlv-spot-apex"><span class="knlv-eyebrow">Tâm điểm</span><a class="knlv-spot-series" href="' . esc_url(knlv_league_url($lg)) . '">' . knlv_img('leagues', $lg['id'], 'Logo ' . $lg['name'], 18) . esc_html($lg['name']) . '</a></header>'
        . '<h2 class="screen-reader-text" id="knlv-spot-h">Trận tâm điểm: ' . esc_html($m['home']['name'] . ' vs ' . $m['away']['name']) . '</h2>'
        . '<a class="knlv-spot-tie" href="' . esc_url(knlv_match_url($m)) . '">'
        . '<span class="knlv-spot-crew">' . knlv_img('teams', $m['home']['logo'], 'Logo ' . $m['home']['name'], 56) . '<b>' . esc_html($m['home']['name']) . '</b></span>'
        . '<span class="knlv-spot-between"><time datetime="' . esc_attr(gmdate('c', (int) $m['ts'])) . '">' . esc_html(knlv_when((int) $m['ts'])) . '</time>'
        . '<span class="knlv-countdown" data-countdown="' . (int) $m['ts'] . '" aria-label="Thời gian đến giờ bóng lăn"></span></span>'
        . '<span class="knlv-spot-crew">' . knlv_img('teams', $m['away']['logo'], 'Logo ' . $m['away']['name'], 56) . '<b>' . esc_html($m['away']['name']) . '</b></span></a>'
        . '<div class="knlv-spot-mks">' . $block('Châu Á', 'ah', array('Kèo', 'Chủ', 'Khách')) . $block('Tài xỉu', 'ou', array('Kèo', 'Tài', 'Xỉu')) . $block('1X2', 'mw', array('1', 'X', '2')) . '</div>'
        . '</article>';
}

function knlv_live_strip(int $max = 14): string
{
    $live = knlv_match_feed('live.json');
    if (is_wp_error($live)) {
        return '';
    }
    $rows = array_values(array_filter($live['matches'], fn ($m) => in_array(knlv_state($m), array('live', 'ht'), true)));
    if (!$rows) {
        return '';
    }
    usort($rows, fn ($a, $b) => array(!$a['hot'], $a['ts']) <=> array(!$b['hot'], $b['ts']));
    $html = '';
    foreach (array_slice($rows, 0, $max) as $m) {
        $score = knlv_score($m) ?? array(0, 0);
        $state = knlv_state($m);
        $html .= sprintf(
            '<a class="knlv-livechip knlv-so-%1$s" href="%2$s" data-mid="%3$d" data-ts="%4$d" data-state="%1$s"><b class="knlv-livechip-min" data-status>%5$s</b>'
            . '<span class="knlv-livechip-t">%6$s</span><span class="knlv-livechip-s" data-score><b>%7$d</b><i>-</i><b>%8$d</b></span><span class="knlv-livechip-t">%9$s</span></a>',
            esc_attr($state),
            esc_url(knlv_match_url($m)),
            (int) $m['id'],
            (int) $m['ts'],
            esc_html(knlv_status_label($m)),
            esc_html($m['home']['name']),
            (int) $score[0],
            (int) $score[1],
            esc_html($m['away']['name'])
        );
    }
    return '<section class="knlv-onlive" data-live-date="live" aria-labelledby="knlv-live-h"><header class="knlv-onlive-caption"><span class="knlv-bullet" aria-hidden="true"></span>'
        . '<h2 id="knlv-live-h">Đang diễn ra <small>' . count($rows) . ' trận</small></h2><a href="' . esc_url(knlv_url('live')) . '">Tỷ số trực tuyến →</a></header>'
        . '<div class="knlv-onlive-track">' . $html . '</div></section>';
}

function knlv_insight_card(string $eyebrow, string $title, string $hint, array $rows): string
{
    if (!$rows) {
        return '';
    }
    $li = '';
    foreach ($rows as $i => [$m, $value]) {
        $li .= '<li><a href="' . esc_url(knlv_match_url($m)) . '"><span class="knlv-ins-n">' . ($i + 1) . '</span><span class="knlv-ins-m"><b>'
            . esc_html($m['home']['name']) . ' – ' . esc_html($m['away']['name']) . '</b><small>' . esc_html(knlv_when((int) $m['ts']) . ' · ' . ($m['league_rec']['name'] ?? '')) . '</small></span>'
            . '<span class="knlv-ins-v">' . $value . '</span></a></li>';
    }
    return '<article class="knlv-ins"><header><span class="knlv-eyebrow">' . esc_html($eyebrow) . '</span><h3>' . esc_html($title) . '</h3><p>' . esc_html($hint) . '</p></header><ol>' . $li . '</ol></article>';
}

function knlv_insights(int $n = 6): string
{
    $pool = knlv_keo_pool();
    if (!$pool) {
        return '';
    }
    $moves = array();
    foreach ($pool as $m) {
        $best = null;
        foreach (array(0 => 'Chủ', 1 => 'Hòa', 2 => 'Khách') as $i => $side) {
            $now = knlv_num($m['odds']['mw'][$i] ?? null);
            $was = knlv_num($m['open']['mw'][$i] ?? null);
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
    $moves = array_map(fn ($x) => array($x[0], '<i class="knlv-ins-lateral">' . esc_html($x[1][1]) . '</i><span class="knlv-chip knlv-so-' . ($x[1][0] > 0 ? 'up' : 'down') . '">'
        . esc_html($x[1][2] . ' → ' . $x[1][3]) . ' ' . ($x[1][0] > 0 ? '▲' : '▼') . '</span>'), array_slice($moves, 0, $n));

    $goals = array_values(array_filter($pool, fn ($m) => knlv_num($m['odds']['ou'][0] ?? null) !== null));
    usort($goals, fn ($a, $b) => (float) $b['odds']['ou'][0] <=> (float) $a['odds']['ou'][0]);
    $goals = array_map(fn ($m) => array($m, '<i class="knlv-ins-lateral">Mốc · giá Tài</i><span class="knlv-ins-record"><span class="knlv-chip knlv-so-gold">' . esc_html((string) $m['odds']['ou'][0]) . '</span>' . knlv_keo_cell((string) ($m['odds']['ou'][1] ?? ''), (float) $m['odds']['ou'][0] === (float) ($m['open']['ou'][0] ?? 0) ? (string) ($m['open']['ou'][1] ?? '') : null) . '</span>'), array_slice($goals, 0, $n));

    $fav = array();
    foreach ($pool as $m) {
        $h = knlv_num($m['odds']['mw'][0] ?? null);
        $a = knlv_num($m['odds']['mw'][2] ?? null);
        if ($h && $a) {
            $i = $h <= $a ? 0 : 2;
            $fav[] = array($m, min($h, $a), $m[$i ? 'away' : 'home']['name'], (string) ($m['open']['mw'][$i] ?? ''));
        }
    }
    usort($fav, fn ($x, $y) => $x[1] <=> $y[1]);
    $fav = array_map(fn ($x) => array($x[0], '<i class="knlv-ins-lateral">' . esc_html($x[2]) . '</i>' . knlv_keo_cell((string) $x[1], $x[3])), array_slice($fav, 0, $n));

    $cards = knlv_insight_card('Biến động', 'Giá 1X2 thay đổi mạnh nhất', 'So với giá mở cửa, hôm nay và ngày mai.', $moves)
        . knlv_insight_card('Bàn thắng', 'Đường tài xỉu cao nhất', 'Nhà cái kỳ vọng nhiều bàn thắng nhất.', $goals)
        . knlv_insight_card('Cửa trên', 'Đội được đánh giá cao nhất', 'Giá thắng 1X2 thấp nhất của chủ hoặc khách.', $fav);
    return $cards === '' ? '' : '<section class="knlv-insights" aria-label="Phân tích tỷ lệ kèo">' . $cards . '</section>';
}

function knlv_league_odds(int $per = 8): string
{
    $by = array();
    foreach (array(0, 1, 2) as $d) {
        foreach (knlv_keo_flat(knlv_today('Ymd', $d)) as $m) {
            if (knlv_keo_rank($m) < 12) {
                $by[(int) $m['league_rec']['id']][] = $m;
            }
        }
    }
    if (!$by) {
        return '';
    }
    uksort($by, fn ($a, $b) => knlv_keo_rank(array('league_rec' => array('id' => $a))) <=> knlv_keo_rank(array('league_rec' => array('id' => $b))));
    $tabs = $panes = '';
    $first = true;
    foreach ($by as $id => $rows) {
        usort($rows, fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $lg = $rows[0]['league_rec'];
        $key = 'lg-' . $id;
        $tabs .= '<button type="button" role="tab" id="knlv-tab-' . $key . '" aria-controls="knlv-pane-' . $key . '" aria-selected="' . ($first ? 'true' : 'false') . '"' . ($first ? '' : ' tabindex="-1"') . '>'
            . knlv_img('leagues', $id, 'Logo ' . $lg['name'], 18) . '<span>' . esc_html($lg['short'] ?? $lg['name']) . '</span><small>' . count($rows) . '</small></button>';
        $list = '';
        foreach (array_slice($rows, 0, $per) as $m) {
            $list .= '<a class="knlv-lo-record" href="' . esc_url(knlv_match_url($m)) . '"><span class="knlv-lo-hourmark">' . esc_html(knlv_when((int) $m['ts'])) . '</span>'
                . '<span class="knlv-lo-pairs">' . knlv_side($m['home']) . knlv_side($m['away']) . '</span>'
                . '<span class="knlv-lo-bazaar" data-l="Châu Á">' . knlv_keo_market($m, 'ah') . '</span>'
                . '<span class="knlv-lo-bazaar" data-l="Tài xỉu">' . knlv_keo_market($m, 'ou') . '</span>'
                . '<span class="knlv-lo-bazaar" data-l="1X2">' . knlv_keo_market($m, 'mw') . '</span></a>';
        }
        $panes .= '<div class="knlv-lo-pane" role="tabpanel" id="knlv-pane-' . $key . '" aria-labelledby="knlv-tab-' . $key . '"' . ($first ? '' : ' hidden') . '>'
            . '<div class="knlv-lo-caption" aria-hidden="true"><span>Giờ</span><span>Trận</span><span>Châu Á</span><span>Tài xỉu</span><span>1X2</span></div>' . $list
            . '<a class="knlv-lo-rest" href="' . esc_url(knlv_league_url($lg)) . '">Lịch, BXH, thống kê ' . esc_html($lg['name']) . ' →</a></div>';
        $first = false;
    }
    return '<section class="knlv-lo knlv-ticketbox-leave" aria-labelledby="knlv-lo-h"><header class="knlv-chapter-caption"><div><span class="knlv-eyebrow">3 ngày tới</span><h2 id="knlv-lo-h">Kèo các giải lớn</h2></div></header>'
        . '<div class="knlv-lo-switches" role="tablist" aria-label="Giải đấu" data-tabs>' . $tabs . '</div>' . $panes . '</section>';
}

function knlv_ou_result(int $goals, float $line): array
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

function knlv_keo_results(int $max = 12): string
{
    $ymd = knlv_today('Ymd', -1);
    $feed = knlv_match_feed('fixtures/' . $ymd . '.json');
    if (is_wp_error($feed)) {
        return '';
    }
    $odds = array();
    foreach (knlv_keo_flat($ymd, false) as $m) {
        $odds[(int) $m['id']] = $m;
    }
    $rows = array();
    $sum = array('over' => 0, 'under' => 0, 'push' => 0, 'fw' => 0, 'fd' => 0, 'fl' => 0);
    foreach ($feed['matches'] as $m) {
        $o = $odds[(int) $m['id']] ?? null;
        $score = knlv_state($m) === 'done' ? knlv_score($m) : null;
        if (!$o || !$score) {
            continue;
        }
        $line = knlv_num($o['odds']['ou'][0] ?? null);
        $ou = $line !== null ? knlv_ou_result($score[0] + $score[1], $line) : null;
        $h = knlv_num($o['odds']['mw'][0] ?? null);
        $a = knlv_num($o['odds']['mw'][2] ?? null);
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
    usort($rows, fn ($x, $y) => array(knlv_keo_rank($x[0]), $x[0]['ts']) <=> array(knlv_keo_rank($y[0]), $y[0]['ts']));
    $tr = '';
    foreach (array_slice($rows, 0, $max) as [$m, $score, $line, $ou, $fav]) {
        $tr .= '<tr><td class="knlv-kr-hourmark">' . esc_html(knlv_time((int) $m['ts'])) . '<small>' . esc_html($m['league_rec']['short'] ?? $m['league_rec']['name'] ?? '') . '</small></td>'
            . '<td class="knlv-kr-tie"><a href="' . esc_url(knlv_match_url($m)) . '">' . knlv_side($m['home'], 16) . knlv_side($m['away'], 16) . '</a></td>'
            . '<td class="knlv-kr-scoreline"><b>' . (int) $score[0] . '</b><b>' . (int) $score[1] . '</b></td>'
            . '<td>' . ($ou ? '<span class="knlv-kr-stroke">' . esc_html((string) $line) . '</span><span class="knlv-badge knlv-so-' . $ou[1] . '">' . esc_html($ou[0]) . '</span>' : '—') . '</td>'
            . '<td>' . ($fav ? '<span class="knlv-kr-fav">' . esc_html($fav[0]) . ' <i>' . esc_html((string) $fav[1]) . '</i></span><span class="knlv-badge knlv-so-' . $fav[2][1] . '">' . esc_html($fav[2][0]) . '</span>' : '—') . '</td></tr>';
    }
    $total = count($rows);
    $pct = fn ($n, $of) => $of ? round(100 * $n / $of) : 0;
    $ou_n = $sum['over'] + $sum['under'] + $sum['push'];
    $fav_n = $sum['fw'] + $sum['fd'] + $sum['fl'];
    $stats = '<ul class="knlv-kr-statistics">'
        . '<li><b>' . $total . '</b><span>Trận có kèo đã đá</span></li>'
        . '<li><b>' . $pct($sum['over'], $ou_n) . '%</b><span>Về Tài (' . $sum['over'] . '/' . $ou_n . ')</span><i style="--w:' . $pct($sum['over'], $ou_n) . '%"></i></li>'
        . '<li><b>' . $pct($sum['under'], $ou_n) . '%</b><span>Về Xỉu (' . $sum['under'] . '/' . $ou_n . ')</span><i style="--w:' . $pct($sum['under'], $ou_n) . '%"></i></li>'
        . '<li><b>' . $pct($sum['fw'], $fav_n) . '%</b><span>Cửa trên thắng (' . $sum['fw'] . '/' . $fav_n . ')</span><i style="--w:' . $pct($sum['fw'], $fav_n) . '%"></i></li></ul>';
    return '<section class="knlv-kr knlv-ticketbox-leave" aria-labelledby="knlv-kr-h"><header class="knlv-chapter-caption"><div><span class="knlv-eyebrow">' . esc_html(knlv_date_label(knlv_today('Y-m-d', -1))) . '</span>'
        . '<h2 id="knlv-kr-h">Kết quả đối chiếu kèo hôm qua</h2></div><a class="knlv-chapter-rest" href="' . esc_url(knlv_url('results')) . '">Tất cả kết quả →</a></header>' . $stats
        . '<div class="knlv-kr-container"><table class="knlv-kr-table"><thead><tr><th>Giờ</th><th>Trận</th><th>Tỷ số</th><th>Tài xỉu</th><th>Cửa trên 1X2</th></tr></thead><tbody>' . $tr . '</tbody></table></div>'
        . '<p class="knlv-kr-memo">Đối chiếu tỷ số với đường tài xỉu và đội có giá 1X2 thấp hơn lúc đóng kèo. Dữ liệu thống kê, không phải gợi ý cá cược.</p></section>';
}


function knlv_market_rows(array $pool,string $mk): array {
    return array_values(array_filter($pool,fn($m)=>count(array_filter(array_slice($m['odds'][$mk]??[],0,3),'is_numeric'))===3));
}
function knlv_tiles(array $pool,string $mk,int $max=9): void {
    $labels=['ah'=>['Chấp','Chủ','Khách'],'ou'=>['Mốc','Tài','Xỉu'],'mw'=>['Chủ','Hòa','Khách']];
    $rows=array_slice(knlv_market_rows($pool,$mk),0,$max);
    if (!$rows) echo knlv_empty('Chưa có đủ tỷ lệ cho thị trường này.');
    foreach($rows as $m): ?>
    <a class="knlv-slip" href="<?php echo esc_url(knlv_match_url($m)); ?>">
        <span class="knlv-particulars"><b><?php echo esc_html($m['league_rec']['name']); ?></b><time><?php echo esc_html(knlv_when($m['ts'])); ?></time></span>
        <span class="knlv-two"><?php echo knlv_side($m['home'],32).knlv_side($m['away'],32); ?></span>
        <span class="knlv-quotes"><span><?php foreach($labels[$mk] as $label)echo '<small>'.esc_html($label).'</small>'; ?></span><span class="knlv-kb-bazaar"><?php echo knlv_keo_market($m,$mk); ?></span></span>
    </a>
    <?php endforeach;
}
function knlv_distribution(array $pool,string $mk): array {
    $bins=[];
    foreach(knlv_market_rows($pool,$mk) as $m)$bins[(string)$m['odds'][$mk][0]][]=$m;
    ksort($bins,SORT_NUMERIC);
    return $bins;
}
function knlv_bins(array $bins): void {
    if (!$bins) {echo knlv_empty('Chưa có mốc kèo từ API.');return;}
    $peak=max(array_map('count',$bins));
    echo '<nav class="knlv-scale" aria-label="Chọn mốc kèo">';
    foreach(array_values($bins) as $i=>$rows){
        echo '<a href="#band-'.$i.'"><strong>'.esc_html(array_keys($bins)[$i]).'</strong><i style="--portion:'.round(100*count($rows)/$peak).'%"></i><span>'.count($rows).' trận</span></a>';
    }
    echo '</nav>';
}
