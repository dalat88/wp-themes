<?php
defined('ABSPATH') || exit;

function s265_closed(array $e): array
{
    if ($e['state'] !== 'unk') {
        return $e;
    }
    $season = array_column(s265_fb_league((int) $e['league']['id'])['items'], null, 'id');
    $kept = $season[$e['id']] ?? $e;
    return $kept['state'] === 'ft' ? $kept : $e;
}

function s265_ui_event(array $e): string
{
    $e = s265_closed($e);
    $date = $e['ts'] < time() - 300 * DAY_IN_SECONDS ? 'd/m/y' : 'd/m';
    $score = s265_event_score($e, '-');
    $end = $score !== '-' ? '<b>' . esc_html($score) . '</b>' . ($e['state'] === 'live' ? '<small>' . esc_html($e['label']) . '</small>' : '') : ($e['state'] === 'ns' ? '<i>chưa đá</i>' : '<i>' . esc_html($e['label']) . '</i>');
    $who = fn (array $t) => '<span' . ($t['win'] ? ' class="s265-item-won"' : '') . '>' . s265_logo($t, 20) . '<span>' . esc_html($t['name']) . '</span></span>';
    return s265_event_open($e, 's265-item') . '<time datetime="' . esc_attr(s265_time('c', $e['ts'])) . '">' . ($e['state'] === 'ns' || $e['state'] === 'live' ? s265_time('H:i', $e['ts']) : s265_time($date, $e['ts'])) . '</time><span class="s265-item-pair">' . $who($e['home']) . $who($e['away']) . '</span><span class="s265-item-end">' . $end . '</span>' . s265_event_close($e);
}

function s265_ui_post(array $p): string
{
    return '<article class="s265-napkin"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p><time datetime="' . esc_attr(s265_time('c', $p['ts'])) . '">' . esc_html(s265_weekday(s265_time('Y-m-d', $p['ts'])) . ' ' . s265_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s265_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s265-leaf-head s265-placard">' . s265_crumbs() . '<h1 class="s265-leaf-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s265-leaf-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s265_by_day(array $events, bool $back = false): string
{
    $html = '';
    foreach (s265_event_days($events, $back) as $day => $items) {
        $html .= '<section class="s265-family s265-slip" data-group><header class="s265-family-head"><h3 class="s265-family-name">' . esc_html(s265_day_label($day)) . '</h3><span class="s265-family-count">' . count($items) . ' trận</span></header><div class="s265-family-list">' . implode('', array_map('s265_ui_event', $items)) . '</div></section>';
    }
    return $html;
}

function s265_courses(array $rows): array
{
    $out = array();
    foreach ($rows as $r) {
        $out[$r['zone'][1] !== '' ? $r['zone'][1] : 'Giữa bảng'][] = $r;
    }
    return $out;
}

function s265_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    $course = '';
    foreach ($max ? array_slice($group['rows'], 0, $max) : $group['rows'] as $r) {
        $name = $r['zone'][1] !== '' ? $r['zone'][1] : 'Giữa bảng';
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($name !== $course ? ' class="s265-course-first"' : '') . '><td class="s265-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s265_who($r['team'], 24) . ($name !== $course ? '<small>' . esc_html(s265_small_first($name)) . '</small>' : '') . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s265-roomy">' . (int) $r['w'] . '</td><td class="s265-roomy">' . (int) $r['d'] . '</td><td class="s265-roomy">' . (int) $r['l'] . '</td><td class="s265-roomy">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td>' . ($wide ? '<td class="s265-roomy">' . s265_form_marks($r['form']) . '</td>' : '') . '<td class="s265-rank-points">' . (int) $r['pts'] . '</td></tr>';
        $course = $name;
    }
    return '<div class="s265-scroller s265-carte"><table class="s265-rank">' . (preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">Số</abbr></th><th scope="col">Đội</th><th scope="col">Trận</th>'
        . ($wide ? '<th scope="col" class="s265-roomy">Thắng</th><th scope="col" class="s265-roomy">Hoà</th><th scope="col" class="s265-roomy">Thua</th><th scope="col" class="s265-roomy">Bàn</th>' : '')
        . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th>' . ($wide ? '<th scope="col" class="s265-roomy">Phong độ</th>' : '') . '<th scope="col">Điểm</th></tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s265_rank_keys(array $group): string
{
    return '';
}

function s265_cup_top(array $r): string
{
    $inner = '<span class="s265-saucer"><span>' . s265_logo($r['team'], 56) . '</span></span><b>' . esc_html($r['team']['name']) . '</b><small>' . (int) $r['pts'] . ' điểm, hiệu số ' . ((int) $r['gd'] > 0 ? '+' : '') . (int) $r['gd'] . '</small>';
    return '<li>' . ($r['team']['url'] !== '' ? '<a href="' . esc_url($r['team']['url']) . '">' . $inner . '</a>' : '<div>' . $inner . '</div>') . '</li>';
}

function s265_glass(array $n): string
{
    $html = '';
    $y = 20.0;
    foreach (array('draw', 'away', 'home') as $key) {
        $h = 260 * $n[$key] / $n['done'];
        $html .= '<rect class="s265-searchicon-' . $key . '" x="0" y="' . round($y, 1) . '" width="200" height="' . round($h, 1) . '"/>';
        $y += $h;
    }
    return '<svg class="s265-searchicon" viewBox="0 0 200 300" aria-hidden="true"><defs><clipPath id="s265-searchicon-cut"><path d="M18 20H182L158 264Q156 280 140 280H60Q44 280 42 264z"/></clipPath></defs><g clip-path="url(#s265-searchicon-cut)">' . $html . '</g><path class="s265-searchicon-rim" d="M12 6H188L160 270Q157 288 140 288H60Q43 288 40 270z"/></svg>';
}

function s265_match_head(array $m): string
{
    $e = s265_closed($m['event']);
    $cup = fn (array $t) => '<div class="s265-counter-cup"><span class="s265-saucer"><span>' . s265_logo($t, 72) . '</span></span><h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $rows = '';
    foreach (array_filter(array('Giải' => $e['league']['name'], 'Vòng' => preg_replace('/^Vòng /u', '', $e['round']), 'Giờ' => s265_time('H:i d/m/Y', $e['ts']), 'Sân' => $e['venue'], 'Trọng tài' => $m['referee'], 'Ghi chú' => $e['note'])) as $name => $value) {
        $rows .= '<div><dt>' . $name . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<div class="s265-counter s265-is-' . esc_attr($e['state']) . '">' . $cup($e['home']) . '<div class="s265-counter-bill"><span>' . esc_html($e['state'] === 'ns' ? s265_day_label(s265_time('Y-m-d', $e['ts'])) : $e['label']) . '</span><strong>' . esc_html($e['state'] === 'ns' ? s265_time('H:i', $e['ts']) : s265_event_score($e, '-')) . '</strong><dl>' . $rows . '</dl></div>' . $cup($e['away']) . '</div>';
}
