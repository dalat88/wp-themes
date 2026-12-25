<?php
defined('ABSPATH') || exit;

const S217_CUPS = array(1, 4, 5, 6, 7, 9, 22, 24, 29, 30, 31, 32, 33, 34, 35, 37, 960);

function s217_seal(array $e): string
{
    $long = max(mb_strlen($e['home']['name']), mb_strlen($e['away']['name']));
    $shape = $long > 13 ? 'box' : array('round', 'box', 'oct')[(int) $e['id'] % 3];
    $ink = in_array((int) $e['league']['id'], S217_CUPS, true) ? 'red' : array('blue', 'green')[(int) $e['league']['id'] % 2];
    $score = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $when = s217_time('H:i', $e['ts']);
    $note = $e['state'] === 'ns' && $e['label'] !== 'Chưa xếp giờ' ? '' : $e['label'];
    $cup = (int) $e['league']['id'] === 10 ? 'Giao hữu' : $e['league']['name'];
    $name = mb_strlen($cup) > 22 ? rtrim(mb_substr($cup, 0, 21)) . '…' : $cup;
    return s217_event_open($e, 's217-seal s217-seal-' . $shape . ' s217-ink-' . $ink . ' s217-turn-' . ((int) $e['id'] % 5))
        . '<small>' . esc_html($name) . '</small>'
        . '<b>' . ($score ? esc_html(s217_event_score($e)) : esc_html($when)) . '</b>'
        . '<span class="s217-seal-teams"><span>' . esc_html($e['home']['name']) . '</span><span>' . esc_html($e['away']['name']) . '</span></span>'
        . '<time datetime="' . esc_attr(s217_time('c', $e['ts'])) . '">' . s217_time('d/m/Y', $e['ts']) . '</time>'
        . ($note !== '' ? '<em>' . esc_html($note) . '</em>' : '') . s217_event_close($e);
}

function s217_ui_event(array $e): string
{
    return s217_seal($e);
}

function s217_ui_post(array $p): string
{
    return '<article class="s217-slip"><p>' . esc_html($p['cat']) . '</p><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><time datetime="' . esc_attr(s217_time('c', $p['ts'])) . '">' . s217_time('d/m/Y', $p['ts']) . '</time></article>';
}

function s217_code(string $text): string
{
    return strtoupper(trim((string) preg_replace('/[^a-z0-9]+/', '<', s217_slug($text)), '<'));
}

function s217_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s217-sheetpage-head"><p class="s217-visa" aria-hidden="true">Thị thực</p><div class="s217-visa-body">' . s217_crumbs() . '<h1 class="s217-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s217-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div><p class="s217-visa-date"><span>Ngày xem</span><b>' . s217_time('d/m') . '</b><span>' . s217_time('Y') . '</span></p></header>';
}

function s217_wait(int $ts): string
{
    $days = (int) round((s217_day_ts(s217_time('Y-m-d', $ts)) - s217_day_ts(s217_day())) / DAY_IN_SECONDS);
    return $days > 1 ? 'Còn ' . $days . ' ngày' : ($days === 1 ? 'Ngày mai' : 'Hôm nay');
}

function s217_near_link(array $e): string
{
    return $e['url'] !== '' && $e['ts'] > time() - 10 * DAY_IN_SECONDS ? $e['url'] : $e['league']['url'];
}

function s217_identity(array $e): string
{
    $rows = array('Giải' => $e['league']['name'], 'Lượt' => $e['round'], 'Giờ Việt Nam' => s217_time('H:i', $e['ts']) . ', ' . s217_small_first(s217_weekday(s217_time('Y-m-d', $e['ts']))) . ' ' . s217_time('d/m/Y', $e['ts']), 'Sân' => $e['venue'], 'Thời gian chờ' => $e['state'] === 'live' ? $e['label'] : s217_wait($e['ts']));
    $html = '';
    foreach (array_filter($rows) as $name => $value) {
        $html .= '<div><dt>' . esc_html($name) . '</dt><dd>' . esc_html($value) . '</dd></div>';
    }
    $photo = fn (array $t) => '<span class="s217-id-photo">' . s217_logo($t, 84) . '</span>';
    $score = $e['home']['score'] !== '' ? ' ' . s217_event_score($e) . ' ' : ' gặp ';
    return '<div class="s217-id">' . $photo($e['home']) . $photo($e['away']) . '<div class="s217-id-data"><h2><a href="' . esc_url(s217_near_link($e)) . '">' . esc_html($e['home']['name'] . $score . $e['away']['name']) . '</a></h2><dl>' . $html . '</dl></div></div>';
}

function s217_code_lines(array $e): string
{
    $one = 'P<' . s217_code($e['home']['name']) . '<<' . s217_code($e['away']['name']);
    $two = s217_time('ymd', $e['ts']) . '<' . s217_time('Hi', $e['ts']) . '<' . s217_code($e['league']['name']);
    $fill = fn (string $s) => str_pad(substr($s, 0, 44), 44, '<');
    return '<p class="s217-mrz" aria-hidden="true"><span>' . esc_html($fill($one)) . '</span><span>' . esc_html($fill($two)) . '</span></p>';
}

function s217_gates(array $seasons): string
{
    $html = '';
    foreach ($seasons as $s) {
        $next = array_values(array_filter($s['items'], fn ($e) => in_array($e['state'], array('ns', 'live'), true)));
        if (!$next) {
            continue;
        }
        $teams = array();
        foreach ($next as $e) {
            $teams[$e['home']['id']] = $teams[$e['away']['id']] = true;
        }
        $html .= '<li><a href="' . esc_url($s['league']['url']) . '">' . s217_logo($s['league'], 44) . '<span><b>' . esc_html($s['league']['name']) . '</b><small>Trận đầu tiên phía trước: ' . s217_time('d/m/Y', $next[0]['ts']) . '. ' . count($next) . ' trận đã có lịch, ' . count($teams) . ' đội.</small></span><strong>' . esc_html(s217_wait($next[0]['ts'])) . '</strong></a></li>';
    }
    return $html;
}

function s217_trail(array $items, string $team): string
{
    $html = '';
    foreach ($items as $e) {
        $home = $e['home']['name'] === $team;
        $them = $home ? $e['away'] : $e['home'];
        $us = $home ? $e['home'] : $e['away'];
        $done = $e['home']['score'] !== '';
        $sign = !$done ? 'next' : ($us['win'] ? 'win' : ($them['win'] ? 'lose' : 'draw'));
        $html .= '<li class="s217-breadcrumb-' . $sign . '"><a href="' . esc_url(s217_near_link($e)) . '"><time datetime="' . esc_attr(s217_time('c', $e['ts'])) . '">' . s217_time('d/m/y', $e['ts']) . '</time>' . s217_logo($them, 34) . '<b>' . esc_html($them['name']) . '</b><span>' . ($done ? esc_html($us['score'] . ' – ' . $them['score']) : s217_time('H:i', $e['ts'])) . '</span><small>' . esc_html($e['round']) . '</small></a></li>';
    }
    return $html;
}

function s217_view_pool_next(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $open = fn ($e) => in_array($e['state'], array('ns', 'live'), true);
    $list = s217_pool(0, 7);
    $items = array_values(array_filter($list['items'], $open));
    $html = $items ? '<div data-board>' . s217_filters($items) . s217_by_day($items) . '<p class="s217-scoreboard-none" data-none hidden>Không có trận nào khớp bộ lọc.</p></div>' : s217_state(s217_list(array(), $list), 'Bảy ngày tới chưa có đội tuyển nào ra sân.');
    $seen = array_column($items, 'id');
    $later = '';
    foreach (array(7, 5) as $id) {
        $season = s217_fb_league($id);
        $next = array_values(array_filter($season['items'], fn ($e) => $open($e) && !in_array($e['id'], $seen, true)));
        $later .= $next ? s217_section($season['league']['name'] . ', từ ' . s217_time('d/m/Y', $next[0]['ts']), s217_by_day(array_slice($next, 0, 24)), $season['league']['url'], 'Trang giải') : '';
    }
    return array('html' => s217_live('next', s217_stamp($list) . $html) . $later, 'ttl' => 120);
}
