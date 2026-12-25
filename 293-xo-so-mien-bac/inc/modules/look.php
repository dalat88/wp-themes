<?php
defined('ABSPATH') || exit;

function s153_ui_post(array $p): string
{
    return '<article class="s153-source"><a href="' . esc_url($p['url']) . '"><strong>' . esc_html($p['title']) . '</strong><span>' . esc_html($p['cat']) . '<time datetime="' . esc_attr(s153_time('c', $p['ts'])) . '">' . esc_html(s153_time('d/m', $p['ts'])) . '</time></span></a></article>';
}

function s153_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s153-view-head">' . s153_crumbs() . '<h1 class="s153-view-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s153-view-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s153_hang(array $board, string $key, string $region): string
{
    [$many, $digits] = S153_SIZES[$region === 'mb' ? 'mb' : 'mn'][$key];
    $html = '';
    for ($i = 0; $i < $many; $i++) {
        $n = (string) ($board['prizes'][$key][$i] ?? '');
        $html .= preg_match('/^\d+$/', $n) ? '<li>' . esc_html($n) . '</li>' : '<li class="s153-hold" aria-label="Chưa quay">' . str_repeat('○', $digits) . '</li>';
    }
    return $html;
}

function s153_ui_board(array $draw): string
{
    $region = $draw['region'];
    $keys = array_keys(S153_SIZES[$region === 'mb' ? 'mb' : 'mn']);
    $names = array('g1' => 'Nhất', 'g2' => 'Nhì', 'g3' => 'Ba', 'g4' => 'Tư', 'g5' => 'Năm', 'g6' => 'Sáu', 'g7' => 'Bảy', 'g8' => 'Tám');
    $html = '';
    foreach ($draw['boards'] as $b) {
        $html .= '<article class="s153-shrine"><div class="s153-shrine-top"><h3>' . s153_lot_place_link((string) $b['id'], esc_html($b['name'])) . '</h3><p><span>Giải đặc biệt</span></p><ol>' . s153_hang($b, 'db', $region) . '</ol></div><div class="s153-scrolls">';
        foreach (array_slice($keys, 1) as $key) {
            $html .= '<section class="s153-scroller-' . $key . '"><h4><span class="s153-sr">Giải </span>' . $names[$key] . '</h4><ol>' . s153_hang($b, $key, $region) . '</ol></section>';
        }
        $html .= '</div></article>';
    }
    return '<div class="s153-shrines' . ($region === 'mb' ? ' s153-shrines-north' : '') . (count($draw['boards']) === 1 ? ' s153-shrines-one' : '') . '">' . $html . '</div>';
}

function s153_flip(): string
{
    return '<button type="button" class="s153-flip" data-flip aria-pressed="false">' . s153_icon('swap', 18) . 'Đọc ngang</button>';
}

function s153_couplet(array $sets, string $side, string $name): string
{
    $html = '';
    foreach ($sets[$side] as $i => $list) {
        $html .= '<li><b>' . $i . '</b><span>' . ($list ? implode(' ', array_map(fn ($x) => $x[1] ? '<strong>' . $x[0] . '</strong>' : $x[0], $list)) : '<i>trống</i>') . '</span></li>';
    }
    return '<section class="s153-couplet"><h2>' . esc_html($name) . '</h2><ol>' . $html . '</ol></section>';
}
