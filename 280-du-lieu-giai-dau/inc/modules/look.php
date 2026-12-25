<?php
defined('ABSPATH') || exit;

function s194_ui_event(array $e): string
{
    $name = fn (array $t) => '<span' . ($t['win'] ? ' class="s194-tel-won"' : '') . '>' . esc_html($t['name']) . '</span>';
    $open = $e['home']['score'] === '';
    $end = $open ? ($e['state'] === 'ns' ? s194_time('d/m', $e['ts']) : $e['label']) : $e['home']['score'] . '–' . $e['away']['score'];
    return s194_event_open($e, 's194-tel')
        . '<span class="s194-tel-when">' . esc_html($e['state'] === 'live' ? $e['label'] : s194_time('H:i', $e['ts'])) . '</span>'
        . '<span class="s194-tel-who">' . $name($e['home']) . ' <i>gặp</i> ' . $name($e['away']) . '</span>'
        . '<span class="s194-tel-end">' . esc_html($end) . '</span>'
        . s194_event_close($e);
}

function s194_ui_post(array $p): string
{
    return '<article class="s194-notice"><a href="' . esc_url($p['url']) . '"><span>' . esc_html($p['cat']) . '</span><h3>' . esc_html($p['title']) . '</h3><time datetime="' . esc_attr(s194_time('c', $p['ts'])) . '">Đăng ' . esc_html(s194_time('d/m/Y', $p['ts'])) . '</time></a></article>';
}

function s194_first(string $name): string
{
    $c = mb_strtoupper(mb_substr(remove_accents($name), 0, 1));
    return preg_match('/^[A-Z]$/', $c) ? $c : '#';
}

function s194_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s194-canvas-head"><span class="s194-letter" aria-hidden="true">' . esc_html(s194_first($title)) . '</span><div>' . s194_crumbs() . '<h1 class="s194-canvas-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s194-canvas-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s194_dial(array $letters): string
{
    $html = '';
    foreach (range('A', 'Z') as $c) {
        $html .= isset($letters[$c]) ? '<a href="#van-' . strtolower($c) . '">' . $c . '</a>' : '<span>' . $c . '</span>';
    }
    return '<nav class="s194-dial" aria-label="Chọn chữ cái">' . $html . '</nav>';
}

function s194_dot_line(string $name, string $value, string $url = '', string $find = ''): string
{
    $tag = $url !== '' ? 'a href="' . esc_url($url) . '"' : 'span';
    return '<' . $tag . ' class="s194-dots"' . ($find !== '' ? ' data-find="' . esc_attr(remove_accents(mb_strtolower($find))) . '"' : '') . '><span>' . esc_html($name) . '</span><i></i><b>' . esc_html($value) . '</b></' . ($url !== '' ? 'a' : 'span') . '>';
}

function s194_by_letter(array $lands): array
{
    $out = array();
    foreach ($lands as $land => $rows) {
        $out[s194_first((string) $land)][$land] = $rows;
    }
    ksort($out);
    foreach ($out as &$set) {
        uksort($set, fn ($a, $b) => strnatcasecmp(remove_accents((string) $a), remove_accents((string) $b)));
    }
    return $out;
}

function s194_today_book(array $events, int $max): array
{
    $lands = array();
    foreach (array_slice(s194_event_groups($events), 0, $max) as $g) {
        $lands[$g['league']['country'] ?: 'Khác'][] = array($g['league'], count($g['items']), s194_event_counts($g['items'])['live']);
    }
    return s194_by_letter($lands);
}

function s194_book(array $letters): string
{
    $html = '';
    foreach ($letters as $c => $lands) {
        $body = '';
        foreach ($lands as $land => $rows) {
            $lines = '';
            foreach ($rows as [$l, $n, $live]) {
                $lines .= s194_dot_line($l['name'], $n . ' trận' . ($live ? ', ' . $live . ' đang đá' : ''), $l['url'], $l['name'] . ' ' . $land);
            }
            $body .= '<div class="s194-bookrow-land" data-group><h3>' . s194_flag($rows[0][0]['flag'], (string) $land) . esc_html((string) $land) . '</h3>' . $lines . '</div>';
        }
        $html .= '<section class="s194-bookrow-part" id="van-' . esc_attr(strtolower((string) $c)) . '" data-group><h2 class="s194-letter">' . esc_html((string) $c) . '</h2>' . $body . '</section>';
    }
    return '<div class="s194-bookrow">' . $html . '</div>';
}

function s194_view_leagues(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s194_fb_leagues();
    $lands = array();
    foreach ($list['items'] as $l) {
        $lands[$l['country'] ?: 'Khác'][] = $l;
    }
    $letters = s194_by_letter($lands);
    $html = '';
    foreach ($letters as $c => $set) {
        $body = '';
        foreach ($set as $land => $items) {
            $rows = '';
            foreach ($items as $l) {
                $rows .= s194_dot_line($l['name'], (string) $l['id'], $l['url'], $l['name'] . ' ' . $land);
            }
            $body .= '<details class="s194-land" data-group><summary>' . s194_flag($items[0]['flag'], (string) $land) . '<span>' . esc_html((string) $land) . '</span><small>' . count($items) . ' giải</small></summary><div class="s194-land-list">' . $rows . '</div></details>';
        }
        $html .= '<section class="s194-bookrow-part" id="van-' . esc_attr(strtolower((string) $c)) . '" data-group><h2 class="s194-letter">' . esc_html((string) $c) . '</h2>' . $body . '</section>';
    }
    return array('html' => s194_state($list, 'Danh mục giải đang trống.') . '<div data-board data-whole><div class="s194-strainer s194-ask"><label class="s194-strainer-find">' . s194_icon('search', 22) . '<span class="s194-sr">Tìm giải</span><input type="search" data-find-input placeholder="Gõ tên giải hoặc tên nước, có ' . count($list['items']) . ' giải" autocomplete="off"></label></div>' . s194_dial($letters) . '<div class="s194-bookrow">' . $html . '</div><p class="s194-scoreboard-none" data-none hidden>Không có giải nào khớp.</p></div>', 'ttl' => 3600);
}

function s194_display_ad(array $l): string
{
    $id = (int) $l['id'];
    $season = s194_fb_league($id);
    $n = s194_fb_totals(s194_fb_counted($season['items']));
    $next = s194_event_pick($season['items'], 'ns')[0] ?? null;
    $all = count($season['items']);
    return '<article class="s194-boxed"><a href="' . esc_url($l['url']) . '">' . ($l['logo'] !== '' ? '<img src="' . esc_url($l['logo']) . '" alt="" width="52" height="52" loading="lazy" decoding="async">' : '') . '<h3>' . esc_html($l['name']) . '</h3><p class="s194-boxed-code">Mã giải <b>' . $id . '</b></p>'
        . ($all ? '<progress max="' . $all . '" value="' . (int) $n['done'] . '">' . (int) $n['done'] . '</progress><p>Mùa ' . esc_html(s194_fb_season_name($id, $season['season'])) . ': đã đá ' . (int) $n['done'] . ' trên ' . $all . ' trận</p>' : '')
        . ($next ? '<p class="s194-boxed-next">Kế tiếp ' . esc_html(s194_time('H:i d/m', $next['ts'])) . '<br>' . esc_html($next['home']['name'] . ' gặp ' . $next['away']['name']) . '</p>' : '') . '</a></article>';
}

function s194_white_page(int $id): string
{
    $table = s194_fb_table($id);
    $scorers = s194_fb_scorers($id);
    if (!$table['items']) {
        return '';
    }
    $top = $goals = '';
    foreach (array_slice($table['items'][0]['rows'], 0, 5) as $r) {
        $top .= s194_dot_line((int) $r['rk'] . '. ' . $r['team']['name'], (int) $r['pts'] . ' đ', $r['team']['url']);
    }
    foreach (array_slice($scorers['items'], 0, 4) as $p) {
        $goals .= s194_dot_line($p['name'], (int) $p['goals'] . ' bàn');
    }
    return '<section class="s194-white-col"><h3><a href="' . esc_url(s194_url('standings', array($id, $table['league']['name']))) . '">' . esc_html($table['league']['name']) . '</a></h3><h4>Đầu bảng</h4>' . $top . ($goals !== '' ? '<h4>Ghi bàn nhiều' . ($scorers['late'] ? ', sau ' . (int) $scorers['apps'] . ' trận' : '') . '</h4>' . $goals : '') . '</section>';
}

function s194_classifieds(array $cats): string
{
    $html = '';
    foreach ($cats as $c) {
        $posts = s194_posts(2, $c['slug']);
        $html .= $posts ? '<section><h3><a href="' . esc_url($c['url']) . '">' . esc_html($c['name']) . '</a></h3>' . implode('', array_map('s194_ui_post', $posts)) . '</section>' : '';
    }
    return '<div class="s194-notices">' . $html . '</div>';
}
