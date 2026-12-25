<?php
defined('ABSPATH') || exit;

const S297_VIET_WOMEN = 17895;

function s297_knot_round(string $round): string
{
    return (string) preg_replace(array('/^3rd place.*$/iu', '/^Vòng (\d+) (\d+)$/u', '/ lượt$/u'), array('Tranh hạng ba', 'Vòng $1 lượt $2', ''), $round);
}

function s297_ui_event(array $e): string
{
    $half = fn (array $t, string $at) => '<span class="s297-ribbon-half s297-ribbon-' . $at . ($t['win'] ? ' s297-ribbon-won' : '') . '">' . s297_logo($t, 26) . '<span>' . esc_html($t['name']) . '</span></span>';
    $open = $e['home']['score'] === '';
    $day = s297_weekday(s297_time('Y-m-d', $e['ts']), true) . ' ' . s297_time($e['ts'] < strtotime('-200 days') ? 'd/m/Y' : 'd/m', $e['ts']);
    return s297_event_open($e, 's297-ribbon') . '<span class="s297-ribbon-cloth">' . $half($e['home'], 'home') . '<span class="s297-ribbon-knot"><b>' . esc_html($open ? s297_time('H:i', $e['ts']) : s297_event_score($e, '-')) . '</b></span>' . $half($e['away'], 'away') . '</span><small class="s297-ribbon-note"><time datetime="' . esc_attr(s297_time('c', $e['ts'])) . '">' . esc_html($day . ($open ? '' : ', ' . s297_time('H:i', $e['ts']))) . '</time> <span>' . esc_html($e['league']['name'] . ($e['round'] !== '' ? ', ' . s297_small_first(s297_knot_round($e['round'])) : '')) . '</span>' . ($e['state'] === 'live' || $e['state'] === 'off' ? ' <i>' . esc_html($e['label']) . '</i>' : '') . '</small>' . s297_event_close($e);
}

function s297_ui_post(array $p): string
{
    return '<article class="s297-swatch"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['cat']) . ', <time datetime="' . esc_attr(s297_time('c', $p['ts'])) . '">' . s297_time('d/m/Y', $p['ts']) . '</time></p></article>';
}

function s297_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s297-document-head"><div class="s297-document-patch">' . s297_crumbs() . '<h1 class="s297-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s297-document-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s297_cloth(array $items, array $table): string
{
    $l = $items[0]['league'];
    $first = $table['items'][0]['rows'][0] ?? null;
    return '<section class="s297-cloth"><div class="s297-shellbox s297-cloth-in"><header><h3>' . ($l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name'])) . '</h3><p>' . count($items) . ' trận trong 4 ngày</p>' . ($first && count($table['items']) === 1 ? '<p>Đầu bảng: ' . esc_html($first['team']['name'] . ', ' . $first['pts']) . ' điểm</p>' : '') . '</header><div class="s297-cloth-list">' . implode('', array_map('s297_ui_event', array_slice($items, 0, 4))) . '</div></div></section>';
}

function s297_viet_women(array $seasons): array
{
    $rows = array();
    foreach ($seasons as $season) {
        foreach (s297_event_pick($season['items'], 'ft') as $e) {
            if ($e['home']['id'] === S297_VIET_WOMEN || $e['away']['id'] === S297_VIET_WOMEN) {
                $rows[] = $e;
            }
        }
    }
    usort($rows, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    return $rows;
}
