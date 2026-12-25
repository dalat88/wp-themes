<?php
defined('ABSPATH') || exit;

function s206_minute(array $e): int
{
    if ($e['state'] !== 'live') {
        return $e['state'] === 'ft' ? 90 : 0;
    }
    if (preg_match('/(\d+)/', $e['label'], $m)) {
        return min(90, (int) $m[1]);
    }
    return array('Nghỉ giữa hiệp' => 45, 'Tạm dừng' => 0)[$e['label']] ?? 90;
}

function s206_level(int $minute, string $class): string
{
    $bars = '';
    for ($i = 0; $i < 18; $i++) {
        $on = $minute > $i * 5;
        $bars .= '<rect class="' . ($on ? ($i > 14 ? 's206-level-hot' : 's206-level-on') : 's206-level-off') . '" x="0" y="' . (170 - $i * 10) . '" width="20" height="7" rx="1.500"/>';
    }
    return '<svg class="' . esc_attr($class) . '" viewBox="0 0 20 177" preserveAspectRatio="none" aria-hidden="true">' . $bars . '</svg>';
}

function s206_tile_when(array $e): string
{
    $old = $e['state'] !== 'ns' && $e['ts'] < time() - 11 * DAY_IN_SECONDS;
    return match ($e['state']) {
        'live' => $e['label'],
        'ft' => s206_time($old ? 'd/m/Y' : 'H:i', $e['ts']) . ', xong',
        'ns' => s206_time('Y-m-d', $e['ts']) === s206_day() ? s206_time('H:i', $e['ts']) : s206_time('H:i, d/m', $e['ts']),
        default => s206_time('H:i', $e['ts']) . ', ' . mb_strtolower($e['label']),
    };
}

function s206_ui_event(array $e): string
{
    $side = fn (array $t) => '<span class="s206-tile-side' . ($t['win'] ? ' s206-tile-won' : '') . '"><span>' . esc_html($t['name']) . '</span><b>' . esc_html((string) $t['score']) . '</b></span>';
    return s206_event_open($e, 's206-tile') . s206_level(s206_minute($e), 's206-tile-level') . '<span class="s206-tile-when">' . esc_html(s206_tile_when($e)) . '</span>' . $side($e['home']) . $side($e['away']) . s206_event_close($e);
}

function s206_ui_post(array $p): string
{
    return '<article class="s206-track"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['cat']) . ' <time datetime="' . esc_attr(s206_time('c', $p['ts'])) . '">' . esc_html(s206_time('d/m/Y', $p['ts'])) . '</time></p></article>';
}

function s206_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s206-sheetpage-head">' . s206_crumbs() . '<h1 class="s206-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s206-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s206_group_head(array $group): string
{
    $l = $group['league'];
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    return '<header class="s206-family-head">' . s206_league_mark($l) . '<h3 class="s206-family-name">' . $name . '</h3><span class="s206-family-count">' . esc_html(($l['country'] !== '' ? $l['country'] . ', ' : '') . count($group['items']) . ' trận') . '</span></header>';
}

function s206_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    $most = max(1, max(array_map(fn ($r) => (int) $r['pts'], $group['rows'])));
    foreach ($max ? array_slice($group['rows'], 0, $max) : $group['rows'] as $r) {
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s206-zone-' . $r['zone'][0] . '"' : '') . '><td class="s206-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s206_who($r['team']) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s206-fullrow">' . (int) $r['w'] . '-' . (int) $r['d'] . '-' . (int) $r['l'] . '</td><td class="s206-fullrow">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td>' . ($wide ? '<td class="s206-fullrow">' . s206_form_marks($r['form']) . '</td>' : '') . '<td class="s206-rank-points"><meter min="0" max="' . $most . '" value="' . max(0, (int) $r['pts']) . '" aria-hidden="true"></meter><b>' . (int) $r['pts'] . '</b></td></tr>';
    }
    return '<div class="s206-overflow"><table class="s206-rank">' . ($group['name'] !== '' && preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">#</abbr></th><th scope="col">Đội</th><th scope="col">Trận</th>' . ($wide ? '<th scope="col" class="s206-fullrow">T-H-B</th><th scope="col" class="s206-fullrow">Bàn</th>' : '') . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th>' . ($wide ? '<th scope="col" class="s206-fullrow">5 trận</th>' : '') . '<th scope="col">Điểm</th></tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

function s206_strip(array $e, int $no): string
{
    $live = $e['state'] === 'live';
    $marks = '';
    foreach (array(90, 75, 60, 45, 30, 15, 0) as $m) {
        $marks .= '<i>' . $m . '</i>';
    }
    return '<button type="button" class="s206-beam' . ($live ? ' s206-beam-live' : '') . '" data-tune="' . $no . '" aria-pressed="' . ($no === 1 ? 'true' : 'false') . '" aria-label="' . esc_attr('Kênh ' . $no . ': ' . s206_event_words($e)) . '">'
        . '<span class="s206-beam-key">' . $no . '</span><span class="s206-beam-when">' . esc_html($live ? $e['label'] : s206_time('H:i', $e['ts'])) . ($live || s206_time('Y-m-d', (int) $e['ts']) === s206_day() ? '' : '<small>' . s206_time('d/m', $e['ts']) . '</small>') . '</span>'
        . '<span class="s206-beam-meter"><span class="s206-beam-marks" aria-hidden="true">' . $marks . '</span>' . s206_level(s206_minute($e), 's206-beam-level') . '</span>'
        . '<span class="s206-beam-tape"><span><em>' . esc_html($e['home']['name']) . '</em><b>' . esc_html($e['home']['score'] === '' ? '–' : (string) $e['home']['score']) . '</b></span><span><em>' . esc_html($e['away']['name']) . '</em><b>' . esc_html($e['away']['score'] === '' ? '–' : (string) $e['away']['score']) . '</b></span></span></button>';
}

function s206_face(array $e, int $no, array $more): string
{
    $m = $more[$e['id']] ?? array('event' => $e, 'referee' => '', 'events' => array());
    $last = s206_match_events(array('events' => array_slice(array_reverse($m['events']), 0, 5)) + $m);
    return '<article class="s206-monitor" data-face="' . $no . '"' . ($no === 1 ? '' : ' hidden') . '>' . s206_match_head($m) . ($last !== '' ? $last : '<p class="s206-pointer">' . ($e['state'] === 'live' ? 'Nguồn chưa gửi diễn biến của trận này.' : 'Cột đo sẽ chạy khi bóng lăn lúc ' . s206_time(s206_time('Y-m-d', (int) $e['ts']) === s206_day() ? 'H:i' : 'H:i, d/m', $e['ts']) . '.') . '</p>') . ($e['url'] !== '' ? '<a class="s206-button" href="' . esc_url($e['url']) . '">Mở trận này</a>' : '') . '</article>';
}
