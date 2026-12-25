<?php
defined('ABSPATH') || exit;

function s243_channels(): array
{
    $list = s243_pool(-1, 6, array('leagues' => array_map('intval', S243_SITE['top_leagues'])));
    $names = s243_top_leagues();
    $out = array();
    $pick = 0;
    $best = PHP_INT_MAX;
    foreach (array_values(S243_SITE['top_leagues']) as $i => $id) {
        $mine = array_values(array_filter($list['items'], fn ($e) => (int) $e['league']['id'] === (int) $id));
        $live = s243_event_pick($mine, 'live');
        $next = s243_event_pick($mine, 'ns');
        $done = array_reverse(s243_event_pick($mine, 'ft'));
        $first = $live[0] ?? ($next[0] ?? ($done[0] ?? null));
        $wait = $live ? 0 : ($next ? $next[0]['ts'] : PHP_INT_MAX);
        if ($wait < $best) {
            $best = $wait;
            $pick = $i;
        }
        $rest = array_merge($live, array_slice($next, 0, 5), array_slice($done, 0, 3));
        $out[] = array('no' => $i + 1, 'league' => $names[$id] ?? array('id' => $id, 'name' => 'Giải ' . $id, 'url' => ''), 'first' => $first, 'rest' => array_slice(array_values(array_filter($rest, fn ($e) => !$first || $e['id'] !== $first['id'])), 0, 5));
    }
    $next = array_values(array_filter($list['items'], fn ($e) => $e['state'] === 'ns'));
    return array('items' => $out, 'pick' => $pick, 'next' => $next, 'state' => $list['state'], 'at' => $list['at']);
}

function s243_screen(array $c, bool $on): string
{
    $e = $c['first'];
    $head = '<p class="s243-osd"><b>Kênh ' . $c['no'] . '</b><span>' . esc_html($c['league']['name']) . '</span></p>';
    if (!$e) {
        $body = '<div class="s243-testcard"><div class="s243-testcard-bars" aria-hidden="true"></div><p><b>Kênh đang nghỉ</b> Sáu ngày tới giải này chưa có trận nào được xếp.</p></div>';
    } else {
        $team = fn (array $t) => '<span class="s243-shot-team">' . s243_logo($t, 72) . '<b>' . esc_html($t['name']) . '</b></span>';
        $mid = $e['state'] === 'ns' ? s243_time('H:i', $e['ts']) : s243_event_score($e);
        $say = $e['state'] === 'ns' ? s243_day_label(s243_time('Y-m-d', $e['ts'])) : $e['label'];
        $rows = '';
        foreach ($c['rest'] as $r) {
            $rows .= '<li>' . s243_ui_event($r) . '</li>';
        }
        $body = s243_event_open($e, 's243-shot') . $team($e['home']) . '<span class="s243-shot-mid"><strong>' . esc_html($mid) . '</strong><small>' . esc_html($say) . '</small></span>' . $team($e['away']) . s243_event_close($e) . ($rows !== '' ? '<ul class="s243-stagebox-rows">' . $rows . '</ul>' : '');
    }
    return '<div class="s243-stagebox" data-screen="' . $c['no'] . '"' . ($on ? '' : ' hidden') . '>' . $head . $body . '</div>';
}

function s243_telly(array $set): string
{
    $screens = $keys = $ticks = '';
    foreach ($set['items'] as $i => $c) {
        $on = $i === $set['pick'];
        $screens .= s243_screen($c, $on);
        $keys .= '<li><button type="button" data-channel="' . $c['no'] . '" aria-pressed="' . ($on ? 'true' : 'false') . '"><b>' . $c['no'] . '</b><span>' . esc_html($c['league']['name']) . '</span></button></li>';
        $ticks .= '<text x="' . round(60 + 52 * sin(deg2rad($i * 45)), 1) . '" y="' . round(64 - 52 * cos(deg2rad($i * 45)), 1) . '">' . $c['no'] . '</text>';
    }
    return '<div class="s243-telly"><div class="s243-tube">' . s243_state($set, '') . $screens . '</div><div class="s243-tray"><button type="button" class="s243-knob" data-knob="' . ($set['pick'] + 1) . '" aria-label="Vặn sang kênh kế tiếp"><svg viewBox="0 0 120 120" aria-hidden="true"><g class="s243-knob-nums">' . $ticks . '</g><g class="s243-knob-turn"><circle cx="60" cy="60" r="38"/><path d="M60 26v22"/></g></svg></button><ol class="s243-channels">' . $keys . '</ol><div class="s243-grille" aria-hidden="true"></div></div></div>';
}

function s243_teletext(array $stories): string
{
    $rows = '';
    foreach ($stories as $i => $s) {
        $e = $s['event'];
        $title = $e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . esc_html($s['title']) . '</a>' : esc_html($s['title']);
        $rows .= '<li><span>' . esc_html($s['kind']) . '</span><b>' . $title . '</b><i>' . (101 + $i) . '</i></li>';
    }
    return $rows === '' ? '' : '<section class="s243-words"><header><span>P100</span><h2>Trang chữ kết quả</h2><time>' . s243_time('d/m') . '</time></header><ol>' . $rows . '</ol><p><a href="' . esc_url(s243_url('results')) . '">Sang trang kết quả đầy đủ</a></p></section>';
}

function s243_ui_event(array $e): string
{
    $day = s243_time('Y-m-d', $e['ts']);
    $when = $e['state'] === 'ns' ? s243_time('H:i', $e['ts']) : $e['label'];
    $side = $day === s243_day() && $e['state'] !== 'ft' ? '' : s243_weekday($day, true) . ' ' . s243_time('d/m', $e['ts']);
    $name = fn (array $t, string $c) => '<span class="s243-lineitem-' . $c . ($t['win'] ? ' s243-lineitem-won' : '') . '">' . esc_html($t['name']) . '</span>';
    return s243_event_open($e, 's243-lineitem') . '<span class="s243-lineitem-when"><b>' . esc_html($when) . '</b>' . ($side !== '' ? '<small>' . esc_html($side) . '</small>' : '') . '</span>' . $name($e['home'], 'home') . '<strong>' . esc_html(s243_event_score($e, '-')) . '</strong>' . $name($e['away'], 'away') . s243_event_close($e);
}

function s243_clip_label(array $v): array
{
    $title = trim((string) preg_replace('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u', '', $v['title']));
    $parts = array_map('trim', preg_split('/[|｜]/u', $title) ?: array($title));
    $kinds = array('Highlight' => '/highlight/iu', 'Bản tin' => '/bản tin|thế giới ngoại hạng/iu', 'Góc máy' => '/focus cam/iu', 'Phỏng vấn' => '/interview/iu');
    $kind = 'Clip';
    foreach ($kinds as $name => $test) {
        if ($kind === 'Clip' && preg_match($test, $title)) {
            $kind = $name;
        }
    }
    $head = (string) preg_replace('/^(?:highlights?|trực tiếp)\b[\s:]*/iu', '', $parts[0]);
    if ($kind === 'Highlight' && mb_strtoupper($head) === $head) {
        $head = strtr(mb_convert_case($head, MB_CASE_TITLE), array('Fc' => 'FC', 'Shb' => 'SHB', 'Cahn' => 'CAHN', ' - ' => ' – '));
    }
    return array($kind, $head !== '' ? $head : $title);
}

function s243_video_card(array $v, string $class = ''): string
{
    [$kind, $head] = s243_clip_label($v);
    return '<article class="s243-video' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><div class="s243-video-set"><button type="button" class="s243-video-open" data-video="' . esc_attr($v['id']) . '" data-title="' . esc_attr($v['title']) . '" aria-label="' . esc_attr('Bật clip ' . $head) . '"><img src="' . esc_url($v['image']) . '" alt="" width="320" height="180" loading="lazy" decoding="async"><span class="s243-video-play">' . s243_icon('play', 22) . '</span></button></div><p class="s243-video-day"><span>' . esc_html($kind) . '</span><span>' . esc_html($v['length']) . '</span><time datetime="' . esc_attr(s243_time('c', $v['ts'])) . '">' . esc_html(s243_time('d/m/Y', $v['ts'])) . '</time></p><h3 class="s243-video-title">' . esc_html($head) . '</h3></article>';
}

function s243_ui_post(array $p): string
{
    return '<article class="s243-mag"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p><time datetime="' . esc_attr(s243_time('c', $p['ts'])) . '">' . esc_html(s243_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s243_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s243-sheetpage-head"><div class="s243-sheetpage-glass">' . s243_crumbs() . '<h1 class="s243-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s243-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div><div class="s243-sheetpage-bars" aria-hidden="true"></div></header>';
}
