<?php
defined('ABSPATH') || exit;

function s131_ui_event(array $e): string
{
    $score = s131_event_score($e);
    $day = s131_time($e['ts'] < time() - 200 * DAY_IN_SECONDS ? 'd/m/y' : 'd/m', $e['ts']);
    $team = fn (array $t) => '<span class="s131-thread-team' . ($t['win'] ? ' s131-thread-won' : '') . '">' . s131_logo($t, 22) . '<span>' . esc_html($t['name']) . '</span></span>';
    return s131_event_open($e, 's131-thread')
        . '<span class="s131-thread-time">' . esc_html($e['state'] === 'ns' ? s131_time('H:i', $e['ts']) : ($e['state'] === 'live' ? $e['label'] : $day)) . '<small>' . esc_html(in_array($e['state'], array('ns', 'live'), true) ? $day : $e['label']) . '</small></span>'
        . '<span class="s131-thread-pair">' . $team($e['home']) . '<i>gặp</i>' . $team($e['away']) . '</span>'
        . '<b class="s131-thread-score">' . esc_html($score === '–' ? '' : $score) . '</b>'
        . s131_event_close($e);
}

function s131_ui_post(array $p): string
{
    return '<article class="s131-piece"><a href="' . esc_url($p['url']) . '"><em>' . esc_html($p['cat']) . '</em><h3>' . esc_html($p['title']) . '</h3><time datetime="' . esc_attr(s131_time('c', $p['ts'])) . '">' . esc_html(s131_time('j', $p['ts']) . ' tháng ' . s131_time('n', $p['ts'])) . '</time></a></article>';
}

function s131_share(array $percent): array
{
    $sum = array_sum($percent);
    if ($sum <= 0) {
        return array();
    }
    $exact = array_map(fn ($p) => 100 * $p / $sum, array_values($percent));
    $out = array_map('intval', array_map('floor', $exact));
    $rest = array_map(fn ($p) => $p - floor($p), $exact);
    arsort($rest);
    foreach (array_slice(array_keys($rest), 0, 100 - array_sum($out)) as $i) {
        $out[$i]++;
    }
    return $out;
}

function s131_match_share(array $m): array
{
    return s131_share($m['odds'] ? array_map(fn ($o) => 1 / $o, $m['odds']) : $m['percent']);
}

function s131_stand(array $share, array $names): string
{
    $seats = '';
    $kinds = array_merge(array_fill(0, $share[0], 'home'), array_fill(0, $share[1], 'draw'), array_fill(0, $share[2], 'away'));
    $angles = array();
    foreach (array(14, 17, 20, 23, 26) as $row => $count) {
        foreach (range(0, $count - 1) as $i) {
            $angles[] = array(M_PI - M_PI * $i / ($count - 1), 150 + 42 * $row);
        }
    }
    usort($angles, fn ($a, $b) => array(-round($a[0], 3), $a[1]) <=> array(-round($b[0], 3), $b[1]));
    foreach ($angles as $i => [$turn, $far]) {
        $seats .= '<circle class="s131-seat-' . $kinds[$i] . '" cx="' . round(350 + $far * cos($turn), 1) . '" cy="' . round(340 - $far * sin($turn), 1) . '" r="13"/>';
    }
    $words = $names[0] . ' ' . $share[0] . '%, hoà ' . $share[1] . '%, ' . $names[2] . ' ' . $share[2] . '%';
    return '<svg class="s131-stand" viewBox="0 0 700 360" role="img" aria-label="' . esc_attr($words) . '">' . $seats . '</svg>';
}

function s131_chance(array $percent, array $names): string
{
    $share = s131_share($percent);
    if (!$share) {
        return '';
    }
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<li class="s131-part-' . $side . '"><b>' . $share[$i] . '%</b><span>' . esc_html($names[$i]) . '</span></li>';
    }
    return '<div class="s131-quote-view">' . s131_stand($share, $names) . '<ul class="s131-parts-key">' . $html . '</ul></div>';
}

function s131_strip(array $share): string
{
    return '<svg class="s131-slat" viewBox="0 0 100 6" preserveAspectRatio="none" aria-hidden="true"><rect class="s131-seat-home" width="' . $share[0] . '" height="6"/><rect class="s131-seat-draw" x="' . $share[0] . '" width="' . $share[1] . '" height="6"/><rect class="s131-seat-away" x="' . ($share[0] + $share[1]) . '" width="' . $share[2] . '" height="6"/></svg>';
}

function s131_strip_row(array $c): string
{
    $share = s131_share($c['chance']);
    return s131_event_open($c, 's131-quoteone')
        . '<span class="s131-quoteone-when"><time>' . esc_html(s131_time('H:i', $c['ts'])) . '</time> ' . esc_html($c['league']['name']) . '</span>'
        . '<span class="s131-quoteone-names"><span>' . esc_html($c['home']['name']) . '</span><span>' . esc_html($c['away']['name']) . '</span></span>'
        . s131_strip($share)
        . '<span class="s131-quoteone-part"><b>' . $share[0] . '%</b><span>hoà ' . $share[1] . '%</span><b>' . $share[2] . '%</b></span>'
        . s131_event_close($c);
}

function s131_chance_card(array $c): string
{
    $scores = '';
    foreach (array_slice($c['scores'], 0, 3, true) as $score => $p) {
        $scores .= '<li><b>' . esc_html((string) $score) . '</b> ' . s131_number($p, 1) . '%</li>';
    }
    return '<article class="s131-verdict">' . s131_strip_row($c) . ($scores !== '' ? '<div class="s131-verdict-scores"><span>Tỷ số có xác suất cao nhất</span><ol>' . $scores . '</ol></div>' : '') . '</article>';
}

function s131_form_say(array $m, string $side): string
{
    $marks = array_column(array_slice($m['form'][$side], 0, 5), 'res');
    if (!$marks) {
        return '';
    }
    $n = array_count_values($marks) + array('W' => 0, 'D' => 0, 'L' => 0);
    $bits = array_filter(array($n['W'] ? 'thắng ' . $n['W'] : '', $n['D'] ? 'hoà ' . $n['D'] : '', $n['L'] ? 'thua ' . $n['L'] : ''));
    return $m['event'][$side]['name'] . ' ' . implode(', ', $bits) . ' trong ' . count($marks) . ' trận gần nhất.';
}

function s131_meet_say(array $m): string
{
    $n = s131_h2h_count($m);
    $home = $m['event']['home']['name'];
    $away = $m['event']['away']['name'];
    if (!$n['all']) {
        return 'Nguồn chưa ghi nhận lần gặp nào giữa ' . $home . ' và ' . $away . '.';
    }
    $bits = array_filter(array($n['home'] ? $home . ' thắng ' . $n['home'] : '', $n['away'] ? $away . ' thắng ' . $n['away'] : '', $n['draw'] ? 'hoà ' . $n['draw'] : ''));
    return 'Hai đội đã gặp nhau ' . $n['all'] . ' lần trong dữ liệu của nguồn: ' . implode(', ', $bits) . '. Trung bình mỗi trận có ' . s131_number($n['goals'] / $n['all'], 1) . ' bàn.';
}

function s131_share_say(array $m, array $share): string
{
    $home = $m['event']['home']['name'];
    $away = $m['event']['away']['name'];
    $gap = $share[0] - $share[2];
    $tail = abs($gap) <= 8 ? 'Hai phía gần như ngang nhau.' : ($gap > 0 ? $home : $away) . ' nhỉnh hơn ' . abs($gap) . ' điểm phần trăm.';
    return 'Xác suất trước trận chia ' . $share[0] . '% cho ' . $home . ', ' . $share[1] . '% cho kết quả hoà và ' . $share[2] . '% cho ' . $away . '. ' . $tail;
}

function s131_group_head(array $group): string
{
    $l = $group['league'];
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    return '<header class="s131-rubric"><h3>' . $name . '</h3><span>' . esc_html(($l['country'] !== '' ? $l['country'] . ', ' : '') . count($group['items']) . ' trận') . '</span></header>';
}
