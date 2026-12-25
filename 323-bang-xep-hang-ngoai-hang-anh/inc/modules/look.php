<?php
defined('ABSPATH') || exit;

function s122_ui_event(array $e): string
{
    $lamp = fn (array $t) => $e['state'] === 'ft' ? '<i class="s122-lamp' . ($t['win'] ? ' s122-lamp-up' : ($e['home']['win'] || $e['away']['win'] ? ' s122-lamp-down' : '')) . '"></i>' : '';
    $door = fn (array $t, string $where) => '<span class="s122-door s122-door-' . $where . '">' . $lamp($t) . s122_logo($t, 28) . '<span class="s122-door-name">' . esc_html($t['name']) . '</span>' . ($t['score'] !== '' ? '<b>' . esc_html((string) $t['score']) . '</b>' : '') . '</span>';
    $when = $e['label'] === 'Kết thúc' ? 'Xong' : ($e['state'] === 'live' || $e['state'] === 'ft' ? $e['label'] : ($e['state'] === 'ns' ? s122_time('H:i', $e['ts']) : $e['label']));
    return s122_event_open($e, 's122-lift') . '<span class="s122-lift-sign"><b>' . esc_html($when) . '</b><small>' . esc_html(s122_weekday(s122_time('Y-m-d', $e['ts']), true) . ' ' . s122_time('d/m', $e['ts'])) . '</small></span><span class="s122-lift-doors">' . $door($e['home'], 'home') . $door($e['away'], 'away') . '</span>' . s122_event_close($e);
}

function s122_ui_post(array $p): string
{
    return '<article class="s122-sign"><a href="' . esc_url($p['url']) . '"><time datetime="' . esc_attr(s122_time('c', $p['ts'])) . '"><b>' . esc_html(s122_time('d', $p['ts'])) . '</b>' . esc_html(s122_time('m/Y', $p['ts'])) . '</time><h3>' . esc_html($p['title']) . '</h3><span>' . esc_html($p['cat']) . '</span></a></article>';
}

function s122_floor(array $r): string
{
    static $i = -1;
    $i++;
    $gd = (int) $r['gd'];
    $inner = '<span class="s122-floor-no">' . (int) $r['rk'] . '</span><span class="s122-floor-team">' . s122_logo($r['team'], 24) . '<span>' . esc_html($r['team']['name']) . '</span></span><span>' . (int) $r['pl'] . '</span><span class="s122-cell-more">' . (int) $r['w'] . '-' . (int) $r['d'] . '-' . (int) $r['l'] . '</span><span class="s122-cell-more">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</span><span>' . ($gd > 0 ? '+' : '') . $gd . '</span><b>' . (int) $r['pts'] . '</b>';
    $class = 's122-floor' . ($r['zone'][0] !== '' ? ' s122-floor-' . $r['zone'][0] : '') . ($i ? '' : ' s122-is-here');
    return '<li class="' . $class . '" data-row="' . $i . '">' . ($r['team']['url'] !== '' ? '<a href="' . esc_url($r['team']['url']) . '">' . $inner . '</a>' : '<span>' . $inner . '</span>') . '</li>';
}

function s122_cabin(array $rows, int $i, array $events): string
{
    $r = $rows[$i];
    $gap = fn (int $a, int $b) => (int) $rows[$a]['pts'] - (int) $rows[$b]['pts'];
    $near = ($i > 0 ? '<li>Kém ' . esc_html($rows[$i - 1]['team']['name']) . ' ở tầng trên <b>' . $gap($i - 1, $i) . ' điểm</b></li>' : '') . (isset($rows[$i + 1]) ? '<li>Hơn ' . esc_html($rows[$i + 1]['team']['name']) . ' ở tầng dưới <b>' . $gap($i, $i + 1) . ' điểm</b></li>' : '');
    $next = '';
    foreach ($events as $e) {
        if ($e['state'] === 'ns' && ($e['home']['id'] === $r['team']['id'] || $e['away']['id'] === $r['team']['id'])) {
            $home = $e['home']['id'] === $r['team']['id'];
            $next = '<p class="s122-cabin-next">Trận tới: ' . ($home ? 'tiếp ' . esc_html($e['away']['name']) : 'tới sân ' . esc_html($e['home']['name'])) . ', ' . esc_html(s122_time('H:i d/m', $e['ts'])) . '</p>';
            break;
        }
    }
    $zone = $r['zone'][0] !== '' ? '<p class="s122-cabin-zone s122-cabin-' . $r['zone'][0] . '">' . esc_html($r['zone'][1]) . '</p>' : '<p class="s122-cabin-zone">Ngoài các suất</p>';
    return '<div class="s122-cabin-team" data-cabin="' . $i . '"' . ($i ? ' hidden' : '') . '><p class="s122-cabin-no">' . (int) $r['rk'] . '</p><div class="s122-cabin-name">' . s122_logo($r['team'], 56) . '<div><h2>' . esc_html($r['team']['name']) . '</h2>' . $zone . '</div></div><p class="s122-cabin-sum"><b>' . (int) $r['pts'] . '</b> điểm sau ' . (int) $r['pl'] . ' trận</p>' . s122_form_marks($r['form']) . '<ul class="s122-cabin-near">' . $near . '</ul>' . $next . '</div>';
}

function s122_line(array $rows, int $i, string $name, string $kind): string
{
    $a = $rows[$i];
    $b = $rows[$i + 1];
    $row = fn (array $r) => '<p>' . s122_who($r['team'], 24) . '<b>' . (int) $r['pts'] . '</b></p>';
    $gap = (int) $a['pts'] - (int) $b['pts'];
    return '<article class="s122-stroke s122-stroke-' . $kind . '"><h3>' . esc_html($name) . '</h3>' . $row($a) . '<p class="s122-stroke-cut">' . ($gap ? 'cách ' . $gap . ' điểm' : 'bằng điểm, xét hiệu số') . '</p>' . $row($b) . '</article>';
}

function s122_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s122-sheetpage-head">' . s122_crumbs() . '<h1 class="s122-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s122-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s122_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($max ? array_slice($group['rows'], 0, $max) : $group['rows'] as $r) {
        $gd = (int) $r['gd'];
        $cell = fn ($v) => '<td class="s122-broad">' . $v . '</td>';
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s122-zone-' . $r['zone'][0] . '"' : '') . '><td class="s122-rank-no"><span>' . (int) $r['rk'] . '</span></td><th scope="row">' . s122_who($r['team'], 26) . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? $cell((int) $r['w']) . $cell((int) $r['d']) . $cell((int) $r['l']) . $cell((int) $r['gf']) . $cell((int) $r['ga']) : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td><td class="s122-rank-points">' . (int) $r['pts'] . '</td>' . ($wide ? $cell(s122_form_marks($r['form'])) : '') . '</tr>';
    }
    $more = '';
    foreach ($wide ? array('Thắng', 'Hoà', 'Thua', 'Ghi', 'Thủng') : array() as $name) {
        $more .= '<th scope="col" class="s122-broad">' . $name . '</th>';
    }
    return '<div class="s122-scroller"><table class="s122-rank"><thead><tr><th scope="col">Tầng</th><th scope="col">Đội</th><th scope="col">Trận</th>' . $more . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th><th scope="col">Điểm</th>' . ($wide ? '<th scope="col" class="s122-broad">Năm trận</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}
