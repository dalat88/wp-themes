<?php
defined('ABSPATH') || exit;

function s241_signal(int $live, int $next, int $done, array $feed): string
{
    $ok = in_array($feed['state'], array('ok', 'empty'), true);
    return '<ul class="s241-signal"><li class="s241-led s241-led-' . ($live ? 'red' : 'off') . '"><b>' . $live . '</b> đang đá</li><li class="s241-led s241-led-green"><b>' . $next . '</b> sắp đá</li><li class="s241-led s241-led-grey"><b>' . $done . '</b> đã xong</li><li class="s241-led s241-led-' . ($ok ? 'green' : 'red') . '">' . ($ok ? 'Nguồn thông' : 'Nguồn nghẽn') . ', đọc lúc <time>' . ($feed['at'] ? s241_time('H:i:s', $feed['at']) : '--:--') . '</time></li></ul>';
}

function s241_tile_word(array $e): string
{
    return array('live' => 'Đang đá', 'ns' => 'Chờ', 'ft' => 'Xong', 'off' => 'Không đá', 'unk' => 'Mất tín hiệu')[$e['state']];
}

function s241_tile_clock(array $e): string
{
    if ($e['state'] !== 'ns') {
        return $e['label'];
    }
    $day = s241_time('Y-m-d', $e['ts']);
    return s241_time('H:i', $e['ts']) . ($day === s241_day() ? '' : ' ' . s241_weekday($day, true));
}

function s241_ui_event(array $e): string
{
    $team = fn (array $t) => '<span class="s241-tile-team' . ($t['win'] ? ' s241-tile-won' : '') . '">' . s241_logo($t, 22) . '<span>' . esc_html($t['name']) . '</span><b>' . esc_html((string) $t['score']) . '</b></span>';
    return s241_event_open($e, 's241-tile') . '<span class="s241-tile-clock">' . esc_html(s241_tile_clock($e)) . '</span>' . $team($e['home']) . $team($e['away']) . '<span class="s241-tile-umd"><i>' . s241_tile_word($e) . '</i><span>' . esc_html($e['league']['name']) . '</span></span>' . s241_event_close($e);
}

function s241_wall(int $max): array
{
    $live = s241_fb_live();
    $today = s241_fb_day(s241_day());
    $hot = s241_fb_hot(200);
    $top = array_flip(S241_SITE['top_leagues']);
    $big = fn ($e) => array($top[$e['league']['id']] ?? 99, -$e['hot'], $e['ts']);
    $on = $live['items'];
    usort($on, fn ($a, $b) => $big($a) <=> $big($b));
    $next = array();
    foreach (array_merge($hot['items'], $today['items']) as $e) {
        if ($e['state'] === 'ns' && $e['ts'] > time() - 900) {
            $next[$e['id']] = $e;
        }
    }
    $next = array_values($next);
    usort($next, fn ($a, $b) => array($a['ts'] < time() + 14 * HOUR_IN_SECONDS ? 0 : 1, $big($a)) <=> array($b['ts'] < time() + 14 * HOUR_IN_SECONDS ? 0 : 1, $big($b)));
    $done = array_values(array_filter(s241_event_pick($today['items'], 'ft'), fn ($e) => $e['ts'] > time() - 6 * HOUR_IN_SECONDS));
    usort($done, fn ($a, $b) => $big($a) <=> $big($b));
    $set = array_merge($on, $next);
    $first = $set[0] ?? ($done[0] ?? null);
    $main = null;
    if ($first) {
        $main = s241_fb_match((int) $first['league']['id'], (int) $first['id']);
        $main['event'] = $first;
        $main += array('events' => array(), 'stats' => array(), 'form' => array('home' => array(), 'away' => array()), 'h2h' => array(), 'referee' => '');
    }
    $rest = array_slice($set, 1);
    $keep = array_slice($rest, 0, max($max - 1 - min(3, count($done)), min(count($on), $max - 1)));
    usort($keep, fn ($a, $b) => array($a['state'] === 'live' ? 0 : 1, $a['ts']) <=> array($b['state'] === 'live' ? 0 : 1, $b['ts']));
    $tiles = array_slice(array_merge($keep, $done), 0, $max - 1);
    return array('main' => $main, 'tiles' => $tiles, 'next' => $next, 'state' => $main ? ($today['state'] === 'stale' ? 'stale' : 'ok') : $today['state'], 'at' => $today['at']);
}

function s241_wall_main(array $m): string
{
    $e = $m['event'];
    $side = fn (array $t) => '<div class="s241-pgm-team">' . s241_logo($t, 96) . '<h2>' . esc_html($t['name']) . '</h2></div>';
    $mid = $e['state'] === 'ns' ? s241_time('H:i', $e['ts']) : s241_event_score($e, '-');
    $say = $e['state'] === 'ns' ? s241_day_label(s241_time('Y-m-d', $e['ts'])) : $e['label'];
    $play = s241_match_events(array('events' => array_slice(array_reverse($m['events']), 0, 4)) + $m);
    $facts = $play === '' && $m['form']['home'] ? array_slice(s241_facts($m), 0, 4) : array();
    $note = $play !== '' ? $play : ($facts ? '<ul class="s241-pgm-facts"><li>' . implode('</li><li>', array_map('esc_html', $facts)) . '</li></ul>' : '<p class="s241-pgm-quiet">' . ($e['state'] === 'live' ? 'Nguồn chưa gửi diễn biến chữ của trận này, tỷ số vẫn được cập nhật.' : 'Diễn biến chữ sẽ hiện ở đây khi bóng lăn.') . '</p>');
    return '<section class="s241-pgm s241-is-' . esc_attr($e['state']) . '"' . s241_event_attrs($e) . '><p class="s241-pgm-tag"><span>' . ($e['state'] === 'live' ? 'Ô chính, đang đá' : ($e['state'] === 'ns' ? 'Ô chính, chờ bóng lăn' : 'Ô chính, vừa xong')) . '</span><span>' . esc_html($e['league']['name'] . ($e['round'] !== '' ? ', ' . s241_small_first($e['round']) : '')) . '</span></p><div class="s241-pgm-row">' . $side($e['home']) . '<div class="s241-pgm-mid"><strong>' . esc_html($mid) . '</strong><span>' . esc_html($say) . '</span></div>' . $side($e['away']) . '</div><div class="s241-pgm-note">' . $note . '</div>' . ($e['url'] !== '' ? '<a class="s241-pgm-go" href="' . esc_url($e['url']) . '">Mở trang trận' . s241_icon('go', 16) . '</a>' : '') . '</section>';
}

function s241_run_sheet(array $events): string
{
    $rows = '';
    foreach ($events as $i => $e) {
        $name = esc_html($e['home']['name'] . ' – ' . $e['away']['name']);
        $rows .= '<li><i>' . ($i + 1) . '</i><time datetime="' . esc_attr(s241_time('c', $e['ts'])) . '">' . s241_time('H:i', $e['ts']) . '<small>' . s241_weekday(s241_time('Y-m-d', $e['ts']), true) . '</small></time><span>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $name . '</a>' : $name) . '<small>' . esc_html($e['league']['name']) . '</small></span></li>';
    }
    return $rows === '' ? '' : '<ol class="s241-sheet">' . $rows . '</ol>';
}

function s241_off_air(array $stories): string
{
    $html = '';
    foreach ($stories as $s) {
        $title = $s['event']['url'] !== '' ? '<a href="' . esc_url($s['event']['url']) . '">' . esc_html($s['title']) . '</a>' : esc_html($s['title']);
        $html .= '<li><h3>' . $title . '</h3><p>' . esc_html($s['text']) . '</p></li>';
    }
    return $html === '' ? '' : '<ul class="s241-offair">' . $html . '</ul>';
}

function s241_clip_pair(string $text): string
{
    if (mb_strtoupper($text) !== $text) {
        return $text;
    }
    $keep = array('FC', 'SHB', 'CAHN', 'SLNA', 'HAGL', 'TP.HCM', 'U17', 'U20', 'U21', 'U22', 'U23', 'CLB', 'PSG');
    $words = array_map(fn ($w) => in_array($w, $keep, true) ? $w : mb_convert_case($w, MB_CASE_TITLE), explode(' ', $text));
    return str_replace(' - ', ' – ', implode(' ', $words));
}

function s241_clip_name(array $v): array
{
    $bits = array_values(array_filter(array_map(fn ($s) => trim((string) preg_replace('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u', '', $s)), preg_split('/[|｜]/u', $v['title']) ?: array())));
    $kind = preg_match('/highlight/iu', $v['title']) ? 'Highlight' : (preg_match('/focus cam/iu', $v['title']) ? 'Góc máy riêng' : (preg_match('/interview/iu', $v['title']) ? 'Phỏng vấn' : (preg_match('/bản tin|thế giới ngoại hạng/iu', $v['title']) ? 'Bản tin' : 'Video')));
    $head = trim((string) preg_replace('/^(?:highlights?|trực tiếp)\b[\s:]*/iu', '', $bits[0] ?? $v['title']));
    $head = $kind === 'Highlight' ? s241_clip_pair($head) : $head;
    return array($kind, $head, $kind === 'Highlight' ? ($bits[1] ?? '') : '');
}

function s241_video_card(array $v, string $class = ''): string
{
    [$kind, $head, $more] = s241_clip_name($v);
    return '<article class="s241-video' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><button type="button" class="s241-video-open" data-video="' . esc_attr($v['id']) . '" data-title="' . esc_attr($v['title']) . '" aria-label="' . esc_attr('Phát video ' . $head) . '"><img src="' . esc_url($v['image']) . '" alt="" width="320" height="180" loading="lazy" decoding="async"><span class="s241-video-play">' . s241_icon('play', 20) . '</span></button><p class="s241-video-umd"><i>' . esc_html($kind) . '</i><span>' . esc_html($v['length']) . '</span><time datetime="' . esc_attr(s241_time('c', $v['ts'])) . '">' . s241_time($v['ts'] < time() - 200 * DAY_IN_SECONDS ? 'd/m/Y' : 'd/m', $v['ts']) . '</time></p><h3 class="s241-video-title">' . esc_html($head) . '</h3>' . ($more !== '' ? '<p class="s241-video-more">' . esc_html($more) . '</p>' : '') . '</article>';
}

function s241_ui_post(array $p): string
{
    return '<article class="s241-stream"><time datetime="' . esc_attr(s241_time('c', $p['ts'])) . '">' . esc_html(s241_time('d/m H:i', $p['ts'])) . '</time><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p></article>';
}

function s241_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s241-document-head"><div class="s241-document-tally" aria-hidden="true"></div><div>' . s241_crumbs() . '<h1 class="s241-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s241-document-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . $side . '</header>';
}

function s241_group_head(array $group): string
{
    $l = $group['league'];
    $n = s241_event_counts($group['items']);
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    return '<header class="s241-cluster-head">' . s241_league_mark($l) . '<h3 class="s241-cluster-name">' . $name . ($l['country'] !== '' ? ' <small>' . esc_html($l['country']) . '</small>' : '') . '</h3><span class="s241-cluster-count">' . $n['all'] . ' ô' . ($n['live'] ? ', <b>' . $n['live'] . ' đang sáng</b>' : '') . '</span></header>';
}
