<?php
defined('ABSPATH') || exit;

const S220_LANES = array('ns' => 'Chờ đá', 'live' => 'Đang đá', 'ft' => 'Đã xong');

function s220_dock(): string
{
    $icons = array('fixtures' => 'calendar', 'week' => 'table', 'live' => 'bolt', 'results' => 'ticket', 'standings' => 'cup');
    $names = array('fixtures' => 'Lịch', 'week' => 'Tuần', 'live' => 'Live', 'results' => 'Kết quả', 'standings' => 'BXH');
    $here = s220_view()['key'] ?? '';
    $html = '';
    foreach ($icons as $key => $icon) {
        $url = s220_view_link($key);
        $html .= $url === '' ? '' : '<a href="' . esc_url($url) . '"' . ($here === $key ? ' aria-current="page"' : '') . '>' . s220_icon($icon, 22) . '<span>' . $names[$key] . '</span></a>';
    }
    return '<nav class="s220-dock" aria-label="Lối tắt">' . $html . '</nav>';
}

function s220_ticket(array $e, bool $lane = false): string
{
    $row = fn (array $t) => '<span class="s220-ticket-team' . ($t['win'] ? ' s220-ticket-won' : '') . '">' . s220_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span>' . ($t['score'] !== '' ? '<b>' . esc_html((string) $t['score']) . '</b>' : '') . '</span>';
    $note = $e['state'] === 'ns' ? ($e['label'] === 'Chưa xếp giờ' ? 'Chưa xếp giờ' : 'Chờ đá') : $e['label'];
    $day = s220_time('Y-m-d', $e['ts']) === s220_day() ? '' : ', ' . s220_time('d/m', $e['ts']);
    $foot = $lane ? $e['league']['name'] : $e['round'];
    return s220_event_open($e, 's220-ticket') . '<span class="s220-ticket-top"><time datetime="' . esc_attr(s220_time('c', $e['ts'])) . '">' . s220_time('H:i', $e['ts']) . $day . '</time><em>' . esc_html($note) . '</em></span>' . $row($e['home']) . $row($e['away']) . ($foot !== '' ? '<small>' . esc_html($foot) . '</small>' : '') . s220_event_close($e);
}

function s220_ui_event(array $e): string
{
    return s220_ticket($e);
}

function s220_ui_post(array $p): string
{
    return '<article class="s220-memo"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['cat']) . ', <time datetime="' . esc_attr(s220_time('c', $p['ts'])) . '">' . s220_time('d/m/Y', $p['ts']) . '</time></p></article>';
}

function s220_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s220-document-head"><div class="s220-document-slip">' . s220_crumbs() . '<h1 class="s220-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s220-document-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div><span class="s220-bars" aria-hidden="true"></span></header>';
}

function s220_rank_events(array $a, array $b): int
{
    $top = array_flip(S220_SITE['top_leagues']);
    return array($top[$a['league']['id']] ?? 99, -$a['hot'], $a['ts']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot'], $b['ts']);
}

function s220_lanes(array $sets, array $all): string
{
    $html = '';
    $none = array('ns' => 'Không còn trận nào chờ trong ngày.', 'live' => 'Lúc này chưa có trận nào đang đá.', 'ft' => 'Hôm nay chưa trận nào kết thúc.');
    $link = array('ns' => 'fixtures', 'live' => 'live', 'ft' => 'results');
    foreach (S220_LANES as $state => $name) {
        $cards = '';
        foreach ($sets[$state] as $e) {
            $cards .= '<li data-of="' . esc_attr((string) $e['league']['id']) . '">' . s220_ticket($e, true) . '</li>';
        }
        $more = $all[$state] - count($sets[$state]);
        $html .= '<section class="s220-lane s220-lane-' . $state . '"><h2>' . $name . ' <b>' . $all[$state] . '</b></h2>' . ($cards !== '' ? '<ol>' . $cards . '</ol><p data-lane-none hidden>Giải này không có thẻ ở làn này.</p>' : '<p>' . $none[$state] . '</p>') . ($more > 0 ? '<a href="' . esc_url(s220_url($link[$state])) . '">Còn ' . $more . ' thẻ' . s220_icon('go', 16) . '</a>' : '') . '</section>';
    }
    return $html;
}

function s220_load_table(array $items): string
{
    $grid = $info = array();
    foreach ($items as $e) {
        $id = (int) $e['league']['id'];
        $day = s220_time('Y-m-d', $e['ts']);
        $info[$id] = $e['league'];
        $grid[$id][$day] = ($grid[$id][$day] ?? 0) + 1;
    }
    $days = array_map('s220_day', range(0, 6));
    $head = '<th scope="col">Giải</th>';
    foreach ($days as $i => $day) {
        $link = s220_view_link('fixtures', $i ? $day : '');
        $head .= '<th scope="col"><a href="' . esc_url($link) . '">' . ($i ? s220_weekday($day, true) : 'Nay') . '<small>' . s220_time('d/m', s220_day_ts($day)) . '</small></a></th>';
    }
    $body = '';
    foreach (array_filter(S220_SITE['top_leagues'], fn ($id) => isset($grid[$id])) as $id) {
        $cells = '';
        foreach ($days as $day) {
            $n = $grid[$id][$day] ?? 0;
            $cells .= '<td class="s220-load-' . ($n === 0 ? 0 : ($n < 3 ? 1 : ($n < 6 ? 2 : 3))) . '">' . ($n ?: '') . '</td>';
        }
        $body .= '<tr><th scope="row"><a href="' . esc_url($info[$id]['url']) . '">' . s220_logo($info[$id], 24) . '<span>' . esc_html($info[$id]['name']) . '</span></a></th>' . $cells . '</tr>';
    }
    return $body === '' ? '' : '<div class="s220-load"><table><thead><tr>' . $head . '</tr></thead><tbody>' . $body . '</tbody></table></div>';
}
