<?php
defined('ABSPATH') || exit;

add_filter('body_class', function (array $classes): array {
    $game = (string) (s167_view()['args']['game'] ?? '');
    if ($game !== '') {
        $classes[] = 's167-tone-' . $game;
    }
    return $classes;
}, 20);

function s167_ui_post(array $p): string
{
    $at = (int) array_search($p['cat'], array_column(s167_post_cats(), 'name'), true) % 7;
    return '<article class="s167-folder s167-tone-' . array_keys(S167_VIETLOTT)[$at] . '"><a href="' . esc_url($p['url']) . '"><span class="s167-folder-tab">' . esc_html($p['cat']) . '</span><span class="s167-folder-page"><h3>' . esc_html($p['title']) . '</h3><time datetime="' . esc_attr(s167_time('c', $p['ts'])) . '">' . esc_html(s167_time('d/m/Y', $p['ts'])) . '</time></span></a></article>';
}

function s167_balls(array $numbers, string $special = '', string $class = ''): string
{
    $html = '';
    foreach ($numbers as $n) {
        $html .= '<li>' . esc_html($n) . '</li>';
    }
    if ($special !== '') {
        $html .= '<li class="s167-tile-extra"><span class="s167-sr">Số đặc biệt </span>' . esc_html($special) . '</li>';
    }
    return '<ol class="s167-cards' . (count($numbers) > 10 ? ' s167-cards-many' : '') . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . $html . '</ol>';
}

function s167_ui_draw(string $game, array $draw): string
{
    $side = '';
    foreach ($draw['jackpots'] as $i => $v) {
        $side .= '<div><dt>Jackpot' . (count($draw['jackpots']) > 1 ? ' ' . ($i + 1) : '') . '</dt><dd>' . esc_html(s167_money($v)) . '</dd></div>';
    }
    if ($draw['total'] !== null) {
        $side .= '<div><dt>Tổng ba số</dt><dd>' . (int) $draw['total'] . '</dd></div>' . ($draw['size'] !== '' ? '<div><dt>Nhóm</dt><dd>' . esc_html($draw['size']) . '</dd></div>' : '');
    }
    if (isset($draw['stats']['even'])) {
        $side .= '<div><dt>Chẵn, lẻ</dt><dd>' . (int) $draw['stats']['even'] . ' và ' . (int) $draw['stats']['odd'] . '</dd></div><div><dt>Lớn, nhỏ</dt><dd>' . (int) $draw['stats']['big'] . ' và ' . (int) $draw['stats']['small'] . '</dd></div>';
    }
    return '<article class="s167-sheet s167-tone-' . esc_attr($game) . '"><p class="s167-sheet-name"><b>Kỳ #' . esc_html($draw['ky']) . '</b> <time datetime="' . esc_attr($draw['day']) . '">' . esc_html(s167_weekday($draw['day']) . ', ' . s167_time('d/m/Y', s167_day_ts($draw['day']))) . '</time></p><div class="s167-sheet-body">' . ($draw['numbers'] ? s167_balls($draw['numbers'], $draw['special']) : s167_sets($draw['sets'])) . ($side !== '' ? '<dl class="s167-sheet-side">' . $side . '</dl>' : '') . s167_pot_note($draw) . '</div></article>';
}

function s167_peek(array $draw): string
{
    $set = $draw['numbers'] ?: (array) ($draw['sets']['db'] ?? array());
    $more = count($set) > 7;
    return implode(' ', array_map('esc_html', array_slice($set, 0, 7))) . ($more ? ' …' : '') . ($draw['special'] !== '' ? ' <i>' . esc_html($draw['special']) . '</i>' : '');
}

function s167_drawer(string $game, array $list, bool $open): string
{
    $draw = $list['items'][0] ?? null;
    $old = '';
    foreach (array_slice($list['items'], 1, 5) as $d) {
        $old .= '<li><a href="' . esc_url($d['url']) . '"><span>#' . esc_html($d['ky']) . '</span> <time datetime="' . esc_attr($d['day']) . '">' . esc_html(s167_time('d/m', s167_day_ts($d['day']))) . '</time></a><b>' . s167_peek($d) . '</b></li>';
    }
    $soon = $list['next'] ? s167_time('H:i', $list['next']) . ' ' . mb_strtolower(strtok(s167_day_label(s167_time('Y-m-d', $list['next'])), ',')) : '';
    return '<details class="s167-drawer s167-tone-' . esc_attr($game) . '" data-drawer="' . esc_attr($game) . '"' . ($open ? ' open' : '') . '><summary><span class="s167-drawer-plate"><h2>' . esc_html(S167_VIETLOTT[$game][0]) . '</h2>' . ($draw ? '<small>Kỳ #' . esc_html($draw['ky']) . ', ' . esc_html(s167_time('d/m', s167_day_ts($draw['day']))) . '</small>' : '') . '</span><span class="s167-drawer-peek">' . ($draw ? s167_peek($draw) : 'Chưa có số') . '</span><span class="s167-drawer-soon">' . ($soon !== '' ? '<small>Quay tiếp</small>' . esc_html($soon) : '') . '</span><span class="s167-drawer-knob">' . s167_icon('down', 20) . '</span></summary><div class="s167-drawer-tray">'
        . ($draw ? s167_ui_draw($game, $draw) : '') . s167_state($list, 'Nguồn chưa có kỳ nào của ' . S167_VIETLOTT[$game][0] . '.')
        . ($old !== '' ? '<div class="s167-drawer-old"><h3>Năm kỳ trước</h3><ol>' . $old . '</ol></div>' : '')
        . '<p class="s167-drawer-go"><span>' . esc_html(S167_VIETLOTT[$game][1]) . '.</span><a class="s167-section-link" href="' . esc_url(s167_url('vl-game', array($game))) . '">Cơ cấu giải và các kỳ cũ' . s167_icon('go', 16) . '</a></p></div></details>';
}

function s167_cabinet(bool $all): string
{
    S167_Feed::many(array_map(fn ($g) => "lottery/vietlott/$g.json", array_keys(S167_VIETLOTT)));
    $lists = array();
    $late = '';
    $pick = 'power655';
    foreach (array_keys(S167_VIETLOTT) as $game) {
        $lists[$game] = s167_vl($game, 6);
        $day = $lists[$game]['items'][0]['day'] ?? '';
        if (!in_array($game, array('keno', 'bingo18'), true) && $day > $late) {
            $late = $day;
            $pick = $game;
        }
    }
    $html = '';
    foreach ($lists as $game => $list) {
        $html .= s167_drawer($game, $list, $all || $game === $pick);
    }
    return '<div class="s167-cabinet">' . $html . '</div>';
}

function s167_view_vl_list(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s167_live('vietlott', s167_cabinet(true)), 'ttl' => 60);
}

function s167_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s167-leaf-head">' . s167_crumbs() . '<div class="s167-leaf-front"><h1 class="s167-leaf-title">' . esc_html($title) . '</h1><i aria-hidden="true"></i></div>' . ($lead !== '' ? '<p class="s167-leaf-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s167_heat(array $count, string $word = 'lần'): string
{
    $max = max(1, max($count ?: array(1)));
    $html = '';
    foreach ($count as $n => $k) {
        $html .= '<li><b>' . esc_html((string) $n) . '</b><meter min="0" max="' . $max . '" value="' . (int) $k . '">' . (int) $k . '</meter><span>' . (int) $k . '<span class="s167-sr"> ' . esc_html($word) . '</span></span></li>';
    }
    return '<ol class="s167-counts">' . $html . '</ol>';
}
