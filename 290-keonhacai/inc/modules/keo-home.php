<?php
defined('ABSPATH') || exit;

add_filter('knc_api_first_feeds', fn ($feeds) => array_merge($feeds, array_map(fn ($day) => 'odds/' . knc_today('Ymd', $day) . '.json', array(-1, 1, 2))));

function knc_keo_pool(): array
{
    static $pool = null;
    return $pool ??= array_merge(knc_keo_flat(knc_today('Ymd')), knc_keo_flat(knc_today('Ymd', 1)));
}

function knc_num($v): ?float
{
    return is_numeric($v) ? (float) $v : null;
}

function knc_when(int $ts): string
{
    $day = knc_time($ts, 'Ymd');
    $label = $day === knc_today('Ymd') ? 'Hôm nay' : ($day === knc_today('Ymd', 1) ? 'Ngày mai' : knc_time($ts, 'd/m'));
    return $label . ' ' . knc_time($ts);
}

function knc_side(array $team, int $size = 18): string
{
    return '<span class="knc-flank">' . knc_img('teams', $team['logo'], 'Logo ' . $team['name'], $size) . '<span>' . esc_html($team['name']) . '</span></span>';
}

function knc_keo_spot(): string
{
    $pool = array_values(array_filter(knc_keo_next(), fn ($m) => knc_num($m['odds']['mw'][0] ?? null) && (int) $m['ts'] > time()));
    if (!$pool) {
        return '';
    }
    $gap = fn ($m) => abs(1 / max(1.01, (float) $m['odds']['mw'][0]) - 1 / max(1.01, (float) ($m['odds']['mw'][2] ?? 0)));
    usort($pool, fn ($a, $b) => array(knc_keo_rank($a), $gap($a), $a['ts']) <=> array(knc_keo_rank($b), $gap($b), $b['ts']));
    $m = $pool[0];
    $lg = $m['league_rec'];
    $block = function (string $label, string $mk, array $heads) use ($m) {
        return '<div class="knc-spot-valuations"><b>' . esc_html($label) . '</b><div class="knc-spot-heads">'
            . implode('', array_map(fn ($h) => '<i>' . esc_html($h) . '</i>', $heads)) . '</div><div class="knc-kb-valuations">' . knc_keo_market($m, $mk) . '</div></div>';
    };
    return '<article class="knc-spot" aria-labelledby="knc-spot-h">'
        . '<header class="knc-spot-summit"><span class="knc-eyebrow">Tâm điểm</span><a class="knc-spot-division" href="' . esc_url(knc_league_url($lg)) . '">' . knc_img('leagues', $lg['id'], 'Logo ' . $lg['name'], 18) . esc_html($lg['name']) . '</a></header>'
        . '<h2 class="screen-reader-text" id="knc-spot-h">Trận tâm điểm: ' . esc_html($m['home']['name'] . ' vs ' . $m['away']['name']) . '</h2>'
        . '<a class="knc-spot-contestbox" href="' . esc_url(knc_match_url($m)) . '">'
        . '<span class="knc-spot-crew">' . knc_img('teams', $m['home']['logo'], 'Logo ' . $m['home']['name'], 56) . '<b>' . esc_html($m['home']['name']) . '</b></span>'
        . '<span class="knc-spot-inside"><time datetime="' . esc_attr(gmdate('c', (int) $m['ts'])) . '">' . esc_html(knc_when((int) $m['ts'])) . '</time>'
        . '<span class="knc-countdown" data-countdown="' . (int) $m['ts'] . '" aria-label="Thời gian đến giờ bóng lăn"></span></span>'
        . '<span class="knc-spot-crew">' . knc_img('teams', $m['away']['logo'], 'Logo ' . $m['away']['name'], 56) . '<b>' . esc_html($m['away']['name']) . '</b></span></a>'
        . '<div class="knc-spot-mks">' . $block('Tài xỉu', 'ou', array('Kèo', 'Tài', 'Xỉu')) . $block('1X2', 'mw', array('1', 'X', '2')) . $block('Châu Á', 'ah', array('Kèo', 'Chủ', 'Khách')) . '</div>'
        . '</article>';
}

function knc_live_strip(int $max = 14): string
{
    $live = knc_match_feed('live.json');
    if (is_wp_error($live)) {
        return '';
    }
    $rows = array_values(array_filter($live['matches'], fn ($m) => in_array(knc_state($m), array('live', 'ht'), true)));
    if (!$rows) {
        return '';
    }
    usort($rows, fn ($a, $b) => array(!$a['hot'], $a['ts']) <=> array(!$b['hot'], $b['ts']));
    $html = '';
    foreach (array_slice($rows, 0, $max) as $m) {
        $score = knc_score($m) ?? array(0, 0);
        $state = knc_state($m);
        $html .= sprintf(
            '<a class="knc-livechip knc-may-%1$s" href="%2$s" data-mid="%3$d" data-ts="%4$d" data-state="%1$s"><b class="knc-livechip-min" data-status>%5$s</b>'
            . '<span class="knc-livechip-t">%6$s</span><span class="knc-livechip-s" data-score><b>%7$d</b><i>-</i><b>%8$d</b></span><span class="knc-livechip-t">%9$s</span></a>',
            esc_attr($state),
            esc_url(knc_match_url($m)),
            (int) $m['id'],
            (int) $m['ts'],
            esc_html(knc_status_label($m)),
            esc_html($m['home']['name']),
            (int) $score[0],
            (int) $score[1],
            esc_html($m['away']['name'])
        );
    }
    return '<section class="knc-onlive" data-live-date="live" aria-labelledby="knc-live-h"><header class="knc-onlive-crown"><span class="knc-speck" aria-hidden="true"></span>'
        . '<h2 id="knc-live-h">Đang diễn ra <small>' . count($rows) . ' trận</small></h2><a href="' . esc_url(knc_url('live')) . '">Tỷ số trực tuyến →</a></header>'
        . '<div class="knc-onlive-track">' . $html . '</div></section>';
}

function knc_insight_card(string $eyebrow, string $title, string $hint, array $rows): string
{
    if (!$rows) {
        return '';
    }
    $li = '';
    foreach ($rows as $i => [$m, $value]) {
        $li .= '<li><a href="' . esc_url(knc_match_url($m)) . '"><span class="knc-ins-n">' . ($i + 1) . '</span><span class="knc-ins-m"><b>'
            . esc_html($m['home']['name']) . ' – ' . esc_html($m['away']['name']) . '</b><small>' . esc_html(knc_when((int) $m['ts']) . ' · ' . ($m['league_rec']['name'] ?? '')) . '</small></span>'
            . '<span class="knc-ins-v">' . $value . '</span></a></li>';
    }
    return '<article class="knc-ins"><header><span class="knc-eyebrow">' . esc_html($eyebrow) . '</span><h3>' . esc_html($title) . '</h3><p>' . esc_html($hint) . '</p></header><ol>' . $li . '</ol></article>';
}

function knc_insights(int $n = 6): string
{
    $pool = knc_keo_pool();
    if (!$pool) {
        return '';
    }
    $moves = array();
    foreach ($pool as $m) {
        $best = null;
        foreach (array(0 => 'Chủ', 1 => 'Hòa', 2 => 'Khách') as $i => $side) {
            $now = knc_num($m['odds']['mw'][$i] ?? null);
            $was = knc_num($m['open']['mw'][$i] ?? null);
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
    $moves = array_map(fn ($x) => array($x[0], '<i class="knc-ins-flank">' . esc_html($x[1][1]) . '</i><span class="knc-chip knc-may-' . ($x[1][0] > 0 ? 'up' : 'down') . '">'
        . esc_html($x[1][2] . ' → ' . $x[1][3]) . ' ' . ($x[1][0] > 0 ? '▲' : '▼') . '</span>'), array_slice($moves, 0, $n));

    $goals = array_values(array_filter($pool, fn ($m) => knc_num($m['odds']['ou'][0] ?? null) !== null));
    usort($goals, fn ($a, $b) => (float) $b['odds']['ou'][0] <=> (float) $a['odds']['ou'][0]);
    $goals = array_map(fn ($m) => array($m, '<i class="knc-ins-flank">Mốc · giá Tài</i><span class="knc-ins-record"><span class="knc-chip knc-may-gold">' . esc_html((string) $m['odds']['ou'][0]) . '</span>' . knc_keo_cell((string) ($m['odds']['ou'][1] ?? ''), (float) $m['odds']['ou'][0] === (float) ($m['open']['ou'][0] ?? 0) ? (string) ($m['open']['ou'][1] ?? '') : null) . '</span>'), array_slice($goals, 0, $n));

    $fav = array();
    foreach ($pool as $m) {
        $h = knc_num($m['odds']['mw'][0] ?? null);
        $a = knc_num($m['odds']['mw'][2] ?? null);
        if ($h && $a) {
            $i = $h <= $a ? 0 : 2;
            $fav[] = array($m, min($h, $a), $m[$i ? 'away' : 'home']['name'], (string) ($m['open']['mw'][$i] ?? ''));
        }
    }
    usort($fav, fn ($x, $y) => $x[1] <=> $y[1]);
    $fav = array_map(fn ($x) => array($x[0], '<i class="knc-ins-flank">' . esc_html($x[2]) . '</i>' . knc_keo_cell((string) $x[1], $x[3])), array_slice($fav, 0, $n));

    $cards = knc_insight_card('Biến động', 'Giá 1X2 thay đổi mạnh nhất', 'So với giá mở cửa, hôm nay và ngày mai.', $moves)
        . knc_insight_card('Bàn thắng', 'Đường tài xỉu cao nhất', 'Nhà cái kỳ vọng nhiều bàn thắng nhất.', $goals)
        . knc_insight_card('Cửa trên', 'Đội được đánh giá cao nhất', 'Giá thắng 1X2 thấp nhất của chủ hoặc khách.', $fav);
    return $cards === '' ? '' : '<section class="knc-insights" aria-label="Phân tích tỷ lệ kèo">' . $cards . '</section>';
}

function knc_league_odds(int $per = 8): string
{
    $by = array();
    foreach (array(0, 1, 2) as $d) {
        foreach (knc_keo_flat(knc_today('Ymd', $d)) as $m) {
            if (knc_keo_rank($m) < 12) {
                $by[(int) $m['league_rec']['id']][] = $m;
            }
        }
    }
    if (!$by) {
        return '';
    }
    uksort($by, fn ($a, $b) => knc_keo_rank(array('league_rec' => array('id' => $a))) <=> knc_keo_rank(array('league_rec' => array('id' => $b))));
    $tabs = $panes = '';
    $first = true;
    foreach ($by as $id => $rows) {
        usort($rows, fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $lg = $rows[0]['league_rec'];
        $key = 'lg-' . $id;
        $tabs .= '<button type="button" role="tab" id="knc-tab-' . $key . '" aria-controls="knc-pane-' . $key . '" aria-selected="' . ($first ? 'true' : 'false') . '"' . ($first ? '' : ' tabindex="-1"') . '>'
            . knc_img('leagues', $id, 'Logo ' . $lg['name'], 18) . '<span>' . esc_html($lg['short'] ?? $lg['name']) . '</span><small>' . count($rows) . '</small></button>';
        $list = '';
        foreach (array_slice($rows, 0, $per) as $m) {
            $list .= '<a class="knc-lo-record" href="' . esc_url(knc_match_url($m)) . '"><span class="knc-lo-kickoff">' . esc_html(knc_when((int) $m['ts'])) . '</span>'
                . '<span class="knc-lo-rivals">' . knc_side($m['home']) . knc_side($m['away']) . '</span>'
                . '<span class="knc-lo-valuations" data-l="Tài xỉu">' . knc_keo_market($m, 'ou') . '</span>'
                . '<span class="knc-lo-valuations" data-l="1X2">' . knc_keo_market($m, 'mw') . '</span>'
                . '<span class="knc-lo-valuations" data-l="Châu Á">' . knc_keo_market($m, 'ah') . '</span></a>';
        }
        $panes .= '<div class="knc-lo-pane" role="tabpanel" id="knc-pane-' . $key . '" aria-labelledby="knc-tab-' . $key . '"' . ($first ? '' : ' hidden') . '>'
            . '<div class="knc-lo-crown" aria-hidden="true"><span>Giờ</span><span>Trận</span><span>Tài xỉu</span><span>1X2</span><span>Châu Á</span></div>' . $list
            . '<a class="knc-lo-showall" href="' . esc_url(knc_league_url($lg)) . '">Lịch, BXH, thống kê ' . esc_html($lg['name']) . ' →</a></div>';
        $first = false;
    }
    return '<section class="knc-lo knc-ticketbox-exit" aria-labelledby="knc-lo-h"><header class="knc-section-crown"><div><span class="knc-eyebrow">3 ngày tới</span><h2 id="knc-lo-h">Kèo các giải lớn</h2></div></header>'
        . '<div class="knc-lo-segments" role="tablist" aria-label="Giải đấu" data-tabs>' . $tabs . '</div>' . $panes . '</section>';
}

function knc_ou_result(int $goals, float $line): array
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

function knc_keo_results(int $max = 12): string
{
    $ymd = knc_today('Ymd', -1);
    $feed = knc_match_feed('fixtures/' . $ymd . '.json');
    if (is_wp_error($feed)) {
        return '';
    }
    $odds = array();
    foreach (knc_keo_flat($ymd, false) as $m) {
        $odds[(int) $m['id']] = $m;
    }
    $rows = array();
    $sum = array('over' => 0, 'under' => 0, 'push' => 0, 'fw' => 0, 'fd' => 0, 'fl' => 0);
    foreach ($feed['matches'] as $m) {
        $o = $odds[(int) $m['id']] ?? null;
        $score = knc_state($m) === 'done' ? knc_score($m) : null;
        if (!$o || !$score) {
            continue;
        }
        $line = knc_num($o['odds']['ou'][0] ?? null);
        $ou = $line !== null ? knc_ou_result($score[0] + $score[1], $line) : null;
        $h = knc_num($o['odds']['mw'][0] ?? null);
        $a = knc_num($o['odds']['mw'][2] ?? null);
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
    usort($rows, fn ($x, $y) => array(knc_keo_rank($x[0]), $x[0]['ts']) <=> array(knc_keo_rank($y[0]), $y[0]['ts']));
    $tr = '';
    foreach (array_slice($rows, 0, $max) as [$m, $score, $line, $ou, $fav]) {
        $tr .= '<tr><td class="knc-kr-kickoff">' . esc_html(knc_time((int) $m['ts'])) . '<small>' . esc_html($m['league_rec']['short'] ?? $m['league_rec']['name'] ?? '') . '</small></td>'
            . '<td class="knc-kr-contestbox"><a href="' . esc_url(knc_match_url($m)) . '">' . knc_side($m['home'], 16) . knc_side($m['away'], 16) . '</a></td>'
            . '<td class="knc-kr-tally"><b>' . (int) $score[0] . '</b><b>' . (int) $score[1] . '</b></td>'
            . '<td>' . ($ou ? '<span class="knc-kr-rule">' . esc_html((string) $line) . '</span><span class="knc-badge knc-may-' . $ou[1] . '">' . esc_html($ou[0]) . '</span>' : '—') . '</td>'
            . '<td>' . ($fav ? '<span class="knc-kr-fav">' . esc_html($fav[0]) . ' <i>' . esc_html((string) $fav[1]) . '</i></span><span class="knc-badge knc-may-' . $fav[2][1] . '">' . esc_html($fav[2][0]) . '</span>' : '—') . '</td></tr>';
    }
    $total = count($rows);
    $pct = fn ($n, $of) => $of ? round(100 * $n / $of) : 0;
    $ou_n = $sum['over'] + $sum['under'] + $sum['push'];
    $fav_n = $sum['fw'] + $sum['fd'] + $sum['fl'];
    $stats = '<ul class="knc-kr-statistics">'
        . '<li><b>' . $total . '</b><span>Trận có kèo đã đá</span></li>'
        . '<li><b>' . $pct($sum['over'], $ou_n) . '%</b><span>Về Tài (' . $sum['over'] . '/' . $ou_n . ')</span><i style="--w:' . $pct($sum['over'], $ou_n) . '%"></i></li>'
        . '<li><b>' . $pct($sum['under'], $ou_n) . '%</b><span>Về Xỉu (' . $sum['under'] . '/' . $ou_n . ')</span><i style="--w:' . $pct($sum['under'], $ou_n) . '%"></i></li>'
        . '<li><b>' . $pct($sum['fw'], $fav_n) . '%</b><span>Cửa trên thắng (' . $sum['fw'] . '/' . $fav_n . ')</span><i style="--w:' . $pct($sum['fw'], $fav_n) . '%"></i></li></ul>';
    return '<section class="knc-kr knc-ticketbox-exit" aria-labelledby="knc-kr-h"><header class="knc-section-crown"><div><span class="knc-eyebrow">' . esc_html(knc_date_label(knc_today('Y-m-d', -1))) . '</span>'
        . '<h2 id="knc-kr-h">Kết quả đối chiếu kèo hôm qua</h2></div><a class="knc-section-showall" href="' . esc_url(knc_url('results')) . '">Tất cả kết quả →</a></header>' . $stats
        . '<div class="knc-kr-shellbox"><table class="knc-kr-table"><thead><tr><th>Giờ</th><th>Trận</th><th>Tỷ số</th><th>Tài xỉu</th><th>Cửa trên 1X2</th></tr></thead><tbody>' . $tr . '</tbody></table></div>'
        . '<p class="knc-kr-remark">Đối chiếu tỷ số với đường tài xỉu và đội có giá 1X2 thấp hơn lúc đóng kèo. Dữ liệu thống kê, không phải gợi ý cá cược.</p></section>';
}

function knc_post_magazine(int $n = 5): string
{
    $q = new WP_Query(array('posts_per_page' => $n, 'no_found_rows' => true, 'ignore_sticky_posts' => true));
    if (!$q->have_posts()) {
        return '';
    }
    update_post_thumbnail_cache($q);
    $html = '';
    $i = 0;
    while ($q->have_posts()) {
        $q->the_post();
        $cat = get_the_category();
        $label = $cat ? $cat[0]->name : '';
        $thumb = has_post_thumbnail() ? get_the_post_thumbnail(null, $i === 0 ? 'large' : 'medium', array('loading' => 'lazy', 'alt' => get_the_title())) : '';
        $html .= '<a class="knc-mag-item' . ($i === 0 ? ' knc-may-lead' : '') . '" href="' . esc_url(get_permalink()) . '">'
            . ($thumb ? '<span class="knc-mag-img">' . $thumb . '</span>' : '')
            . '<span class="knc-mag-content">' . ($label ? '<span class="knc-eyebrow">' . esc_html($label) . '</span>' : '')
            . '<b>' . esc_html(get_the_title()) . '</b>' . ($i === 0 ? '<span class="knc-mag-ex">' . esc_html(wp_trim_words(get_the_excerpt(), 26)) . '</span>' : '')
            . '<time datetime="' . esc_attr(get_the_date('c')) . '">' . esc_html(get_the_date('d/m/Y')) . '</time></span></a>';
        $i++;
    }
    wp_reset_postdata();
    return '<section class="knc-mag knc-ticketbox-exit" aria-labelledby="knc-mag-h"><header class="knc-section-crown"><div><span class="knc-eyebrow">Phân tích</span><h2 id="knc-mag-h">Nhận định &amp; soi kèo mới</h2></div>'
        . '<a class="knc-section-showall" href="' . esc_url(knc_url('news')) . '">Tất cả bài viết →</a></header><div class="knc-mag-mesh">' . $html . '</div></section>';
}
