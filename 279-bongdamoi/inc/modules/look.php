<?php
defined('ABSPATH') || exit;

const S252_SENDERS = array(39, 2, 140, 135, 78, 61, 3, 340, 45, 48, 143, 137, 81, 66, 1, 4, 5, 7, 9, 15, 24, 848);

function s252_ui_event(array $e): string
{
    $done = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $side = fn (array $t, string $at) => '<span class="s252-message-team s252-message-' . $at . ($t['win'] ? ' s252-message-won' : '') . '">' . s252_logo($t, 22) . '<span>' . esc_html($t['name']) . '</span></span>';
    $mid = $done ? $e['home']['score'] . ' - ' . $e['away']['score'] : s252_time('H:i', $e['ts']);
    $note = $e['state'] === 'ns' ? s252_time('d/m', $e['ts']) : $e['label'];
    return s252_event_open($e, 's252-message') . $side($e['home'], 'home') . '<b class="s252-message-mid">' . esc_html($mid) . '</b>' . $side($e['away'], 'away') . '<small>' . esc_html($note) . '</small>' . s252_event_close($e);
}

function s252_ui_post(array $p): string
{
    return '<article class="s252-footnote"><span class="s252-footnote-face" aria-hidden="true">' . s252_icon('news', 20) . '</span><p class="s252-footnote-from"><b>' . esc_html($p['cat'] !== '' ? $p['cat'] : 'Ban biên tập') . '</b><time datetime="' . esc_attr(s252_time('c', $p['ts'])) . '">' . esc_html(s252_time('d/m/Y', $p['ts'])) . '</time></p><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p></article>';
}

function s252_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s252-canvas-head">' . s252_crumbs() . '<h1 class="s252-canvas-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s252-canvas-lead">' . s252_icon('mail', 18) . '<span>' . esc_html($lead) . '</span></p>' : '') . $side . '</header>';
}

function s252_group_head(array $group): string
{
    $l = $group['league'];
    $name = esc_html($l['name']);
    return '<header class="s252-cluster-head">' . s252_league_mark($l) . '<h3 class="s252-cluster-name">' . ($l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . $name . '</a>' : $name) . ' <small>' . esc_html($l['country']) . '</small></h3><span class="s252-cluster-count">' . count($group['items']) . '</span></header>';
}

function s252_match_head(array $m): string
{
    $e = $m['event'];
    $open = $e['state'] === 'ns' || $e['home']['score'] === '';
    $row = fn (string $label, array $t) => '<div class="s252-mailhead-team"><dt>' . $label . '</dt><dd>' . s252_logo($t, 44) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2>' . ($open ? '' : '<strong>' . esc_html($t['score']) . '</strong>') . '</dd></div>';
    $line = fn (string $label, string $text) => $text === '' ? '' : '<div><dt>' . $label . '</dt><dd>' . esc_html($text) . '</dd></div>';
    return '<dl class="s252-mailhead s252-is-' . esc_attr($e['state']) . '">' . $row('Chủ nhà', $e['home']) . $row('Đội khách', $e['away']) . $line('Giải', implode(', ', array_filter(array($e['league']['name'], s252_small_first($e['round']))))) . $line('Bóng lăn', s252_time('H:i', $e['ts']) . ' ' . s252_small_first(s252_weekday(s252_time('Y-m-d', $e['ts']))) . ' ' . s252_time('d/m/Y', $e['ts'])) . $line('Tình trạng', $e['state'] === 'ns' ? 'Chưa đá' : $e['label'] . ($e['note'] !== '' ? '. ' . $e['note'] : '')) . $line('Sân', $e['venue']) . $line('Trọng tài', $m['referee']) . '</dl>';
}

function s252_mail_face(array $e): string
{
    return '<span class="s252-mail-face" aria-hidden="true">' . s252_logo($e['away']['win'] ? $e['away'] : $e['home'], 32) . '</span>';
}

function s252_story(array $s, string $class = ''): string
{
    $e = $s['event'];
    $title = esc_html($s['title']);
    return '<article class="s252-thread">' . s252_mail_face($e) . '<p class="s252-thread-from"><b>' . esc_html($e['league']['name']) . '</b><small>' . esc_html($s['kind']) . '</small></p><div><h3>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $title . '</a>' : $title) . '</h3><p>' . esc_html($s['text']) . '</p></div><time datetime="' . esc_attr(s252_time('c', $e['ts'])) . '">' . esc_html(s252_time('H:i d/m', $e['ts'])) . '</time></article>';
}

function s252_mails(array $stories, array $clips, array $next): array
{
    $out = array();
    foreach ($stories as $s) {
        $e = $s['event'];
        $out[] = array('id' => 'e' . $e['id'], 'ts' => $e['ts'], 'boxes' => 'all ' . (in_array($s['kind'], array('Ngược dòng', 'Bất ngờ', 'Mưa bàn thắng', 'Thắng đậm'), true) ? 'odd' : 'plain'), 'face' => s252_mail_face($e), 'from' => $e['league']['name'], 'title' => $s['title'], 'text' => $s['text'], 'url' => $e['url'], 'story' => $s);
    }
    foreach ($clips as $v) {
        $out[] = array('id' => 'v' . $v['id'], 'ts' => $v['ts'], 'boxes' => 'all clip', 'face' => '<span class="s252-mail-face s252-mail-play" aria-hidden="true">' . s252_icon('play', 16) . '</span>', 'from' => 'Video', 'title' => s252_clip_title($v['title']), 'text' => 'Dài ' . $v['length'] . ', đăng trên kênh YouTube của đơn vị giữ bản quyền.', 'url' => s252_url('highlights'), 'clip' => $v);
    }
    usort($out, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    foreach ($next as $e) {
        $out[] = array('id' => 'n' . $e['id'], 'ts' => $e['ts'], 'boxes' => 'next', 'face' => s252_mail_face($e), 'from' => $e['league']['name'], 'title' => $e['home']['name'] . ' gặp ' . $e['away']['name'], 'text' => 'Bóng lăn ' . s252_time('H:i', $e['ts']) . ' ' . s252_small_first(s252_weekday(s252_time('Y-m-d', $e['ts']))) . ($e['venue'] !== '' ? ', sân ' . $e['venue'] : '') . '.', 'url' => $e['url'], 'event' => $e);
    }
    return $out;
}

function s252_mail_row(array $m, bool $first): string
{
    $new = $m['ts'] > time() - 12 * HOUR_IN_SECONDS && $m['ts'] < time();
    $body = $m['face'] . '<span class="s252-mail-from">' . esc_html($m['from']) . '</span><time datetime="' . esc_attr(s252_time('c', $m['ts'])) . '">' . esc_html(s252_time('H:i', $m['ts'])) . '</time><b>' . ($new ? '<i class="s252-sr">Mới: </i>' : '') . esc_html($m['title']) . '</b><span class="s252-mail-text">' . esc_html($m['text']) . '</span>';
    return '<li data-mail="' . esc_attr($m['id']) . '" data-boxes="' . esc_attr($m['boxes']) . '"' . ($new ? ' data-unread' : '') . ($first ? ' data-chosen' : '') . ($m['boxes'] === 'next' ? ' hidden' : '') . '>' . ($m['url'] !== '' ? '<a href="' . esc_url($m['url']) . '">' . $body . '</a>' : '<button type="button">' . $body . '</button>') . '</li>';
}

function s252_mail_score(array $e): string
{
    $row = fn (array $t) => '<li' . ($t['win'] ? ' class="s252-read-won"' : '') . '>' . s252_logo($t, 40) . '<span>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</span><b>' . esc_html($t['score'] !== '' ? $t['score'] : '–') . '</b></li>';
    return '<ul class="s252-read-score">' . $row($e['home']) . $row($e['away']) . '</ul>';
}

function s252_mail_sheet(array $m, array $all, bool $first): string
{
    $e = $m['story']['event'] ?? ($m['event'] ?? null);
    $near = '';
    foreach (array_slice(array_values(array_filter($all, fn ($x) => $x['id'] !== $m['id'] && $x['from'] === $m['from'] && isset($x['story']) === isset($m['story']) && $x['url'] !== '')), 0, 4) as $x) {
        $near .= isset($m['clip']) ? '' : '<li><a href="' . esc_url($x['url']) . '">' . esc_html($x['title']) . '</a> <time>' . esc_html(s252_time('d/m', $x['ts'])) . '</time></li>';
    }
    $half = $e && $e['state'] === 'ft' && count($e['half'] ?? array()) === 2 ? 'Hiệp một ' . implode('-', $e['half']) . '. ' : '';
    $html = isset($m['clip'])
        ? s252_video_card($m['clip'])
        : s252_mail_score($e) . '<p class="s252-read-text">' . esc_html($half . $m['text']) . '</p>' . ($m['url'] !== '' ? '<a class="s252-button" href="' . esc_url($m['url']) . '">' . ($m['boxes'] === 'next' ? 'Mở trang trận' : 'Xem diễn biến và số liệu') . '</a>' : '');
    return '<article class="s252-read" data-sheet="' . esc_attr($m['id']) . '"' . ($first ? '' : ' hidden') . '><p class="s252-read-from">' . $m['face'] . '<span><b>' . esc_html($m['from']) . '</b><small>' . esc_html(($m['story']['kind'] ?? (isset($m['clip']) ? 'Kênh chính chủ' : 'Sắp đá')) . ', ' . s252_time('H:i d/m/Y', $m['ts'])) . '</small></span></p><h2>' . esc_html($m['title']) . '</h2>' . $html . ($near !== '' ? '<div class="s252-read-near"><h3>Cùng giải</h3><ul>' . $near . '</ul></div>' : '') . '</article>';
}

function s252_warm(int $back, array $tables): void
{
    $paths = array('football/hot.json', 'football/video/live.json', 'football/video/news.json', 'football/video/playlists.json');
    foreach (range(0, $back) as $i) {
        $paths[] = s252_fb_path('fixtures', s252_day(-$i));
        $paths[] = s252_fb_path('odds', s252_day(-$i));
    }
    foreach ($tables as $id) {
        $paths[] = 'football/standings/' . $id . '.json';
    }
    S252_Feed::many($paths);
}
