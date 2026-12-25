<?php
defined('ABSPATH') || exit;

function s154_ui_post(array $p): string
{
    return '<article class="s154-sign"><a href="' . esc_url($p['url']) . '"><span class="s154-sign-cat">' . esc_html($p['cat']) . '</span><strong>' . esc_html($p['title']) . '</strong><time datetime="' . esc_attr(s154_time('c', $p['ts'])) . '">' . esc_html(s154_time('d/m/Y', $p['ts'])) . '</time></a></article>';
}

function s154_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s154-document-head">' . s154_crumbs() . '<h1 class="s154-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s154-document-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s154_load(array $board, string $key, string $region): string
{
    [$many, $digits] = S154_SIZES[$region === 'mb' ? 'mb' : 'mn'][$key];
    $html = '';
    for ($i = 0; $i < $many; $i++) {
        $n = (string) ($board['prizes'][$key][$i] ?? '');
        $html .= preg_match('/^\d+$/', $n) ? '<span>' . esc_html($n) . '</span>' : '<span class="s154-pending" aria-label="Chưa quay">' . str_repeat('~', $digits) . '</span>';
    }
    return $html;
}

function s154_ui_board(array $draw): string
{
    $region = $draw['region'];
    $sizes = S154_SIZES[$region === 'mb' ? 'mb' : 'mn'];
    $names = array('g1' => 'Nhất', 'g2' => 'Nhì', 'g3' => 'Ba', 'g4' => 'Tư', 'g5' => 'Năm', 'g6' => 'Sáu', 'g7' => 'Bảy', 'g8' => 'Tám');
    $tags = $rows = $hull = '';
    foreach ($draw['boards'] as $b) {
        $tags .= '<th scope="col"><span class="s154-pilltag">' . s154_lot_place_link((string) $b['id'], esc_html($b['name'])) . '</span></th>';
        $hull .= '<td>' . s154_load($b, 'db', $region) . '</td>';
    }
    foreach (array_reverse(array_diff(array_keys($sizes), array('db'))) as $key) {
        $rows .= '<tr class="s154-hold-' . $key . '"><th scope="row"><span class="s154-sr">Giải </span>' . $names[$key] . '</th>';
        foreach ($draw['boards'] as $b) {
            $rows .= '<td><div class="s154-hold-set s154-hold-set-' . $sizes[$key][0] . '">' . s154_load($b, $key, $region) . '</div></td>';
        }
        $rows .= '</tr>';
    }
    return '<div class="s154-ghe s154-ghe-' . count($draw['boards']) . '"><table><thead><tr><td></td>' . $tags . '</tr></thead><tbody>' . $rows . '</tbody><tfoot><tr><th scope="row"><abbr title="Giải đặc biệt">ĐB</abbr></th>' . $hull . '</tr></tfoot></table></div>';
}

function s154_fleet(array $draw): string
{
    $html = '';
    foreach ($draw['boards'] as $b) {
        $n = (string) ($b['prizes']['db'][0] ?? '');
        $html .= '<li class="s154-boat"><span class="s154-boat-pole" aria-hidden="true"></span><a class="s154-pilltag" href="' . esc_url(s154_lot_place_url((string) $b['id'])) . '">' . esc_html($b['name']) . '</a><p class="s154-boat-hull"><span class="s154-sr">Giải đặc biệt </span>' . (preg_match('/^\d+$/', $n) ? '<b>' . esc_html($n) . '</b>' : '<b class="s154-pending">đang chờ</b>') . '</p></li>';
    }
    return '<ul class="s154-fleet s154-fleet-' . count($draw['boards']) . '">' . $html . '</ul>';
}

function s154_market(): string
{
    $week = s154_lot_calendar();
    $today = (int) s154_time('N');
    $names = array(1 => 'Thứ Hai', 2 => 'Thứ Ba', 3 => 'Thứ Tư', 4 => 'Thứ Năm', 5 => 'Thứ Sáu', 6 => 'Thứ Bảy', 7 => 'Chủ Nhật');
    $html = '';
    foreach ($names as $n => $name) {
        $tags = '';
        foreach ($week[$n]['mn'] ?? array() as $id => $place) {
            $tags .= '<li>' . s154_lot_place_link((string) $id, esc_html($place)) . '</li>';
        }
        $html .= '<li' . ($n === $today ? ' class="s154-market-now"' : '') . '><h3>' . $name . ($n === $today ? ' <small>hôm nay</small>' : '') . '</h3><ul>' . ($tags !== '' ? $tags : '<li>Chưa rõ đài</li>') . '</ul></li>';
    }
    return '<ol class="s154-market">' . $html . '</ol>';
}
