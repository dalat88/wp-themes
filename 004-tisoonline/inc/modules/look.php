<?php
defined('ABSPATH') || exit;

function s208_sent_at(array $e): string
{
    $old = $e['state'] !== 'ns' && $e['ts'] < time() - 11 * DAY_IN_SECONDS;
    return match ($e['state']) {
        'live' => $e['label'],
        'off' => 'Hoãn',
        default => $old ? s208_time('d/m/Y', $e['ts']) : (s208_time('Y-m-d', $e['ts']) === s208_day() ? s208_time('H:i', $e['ts']) : s208_time('H:i, d/m', $e['ts'])),
    };
}

function s208_ticks(array $e): string
{
    if ($e['state'] === 'live') {
        return '<span class="s208-typing" aria-hidden="true"><i></i><i></i><i></i></span>';
    }
    return $e['state'] === 'ft' ? '<svg class="s208-ticks" viewBox="0 0 22 12" width="22" height="12" role="img" aria-label="Đã xong"><path d="m1 6 4 4 8-9M9 9l1 1 9-9"/></svg>' : '';
}

function s208_ui_event(array $e): string
{
    $say = fn (array $t, string $side) => '<span class="s208-bubble s208-bubble-' . $side . ($t['win'] ? ' s208-bubble-won' : '') . '"><span>' . esc_html($t['name']) . '</span>' . ($t['score'] !== '' ? '<b>' . esc_html((string) $t['score']) . '</b>' : '') . '</span>';
    return s208_event_open($e, 's208-parley') . $say($e['home'], 'home') . '<span class="s208-parley-time">' . esc_html(s208_sent_at($e)) . s208_ticks($e) . '</span>' . $say($e['away'], 'away') . s208_event_close($e);
}

function s208_thread(array $e): string
{
    $l = $e['league'];
    $score = $e['home']['score'] !== '' ? $e['home']['score'] . ' - ' . $e['away']['score'] : '';
    return s208_event_open($e, 's208-thread') . '<span class="s208-faceimg">' . (s208_league_mark($l) ?: s208_icon('ball', 20)) . '</span><span class="s208-thread-who"><b>' . esc_html($e['home']['name']) . '</b><b>' . esc_html($e['away']['name']) . '</b></span><span class="s208-thread-side"><span>' . esc_html(s208_sent_at($e)) . s208_ticks($e) . '</span>' . ($score !== '' ? '<strong>' . esc_html($score) . '</strong>' : '') . '</span>' . s208_event_close($e);
}

function s208_chat(array $m): string
{
    $e = $m['event'];
    $main = array_values(array_filter($m['events'], fn ($x) => in_array($x['kind'], array('goal', 'own', 'miss', 'red'), true)));
    $events = count($main) > 4 ? array_slice($main, -8) : array_slice($m['events'], -8);
    $score = $e['home']['score'] !== '' ? $e['home']['score'] . ' - ' . $e['away']['score'] : 'Chưa đá';
    return '<header class="s208-chat-head"><span class="s208-chat-faces">' . s208_logo($e['home'], 40) . s208_logo($e['away'], 40) . '</span><div><h2>' . esc_html($e['home']['name'] . ' gặp ' . $e['away']['name']) . '</h2><p>' . esc_html($e['league']['name'] . ', ' . mb_strtolower($e['state'] === 'ns' ? 'đá lúc ' . s208_time('H:i', $e['ts']) : $e['label'])) . '</p></div></header>'
        . '<p class="s208-chat-pin"><span>' . esc_html($e['home']['name']) . '</span><strong>' . esc_html($score) . '</strong><span>' . esc_html($e['away']['name']) . '</span></p>'
        . '<div class="s208-chat-body"><p class="s208-chat-note">Bóng lăn lúc ' . esc_html(s208_time('H:i, d/m', $e['ts'])) . '</p>' . (s208_match_events(array('events' => $events) + $m) ?: '<p class="s208-chat-note">Chưa có tin nhắn nào từ trận này</p>') . ($e['state'] === 'ft' ? '<p class="s208-chat-note">Trận đấu kết thúc</p>' : '') . '</div>'
        . ($e['url'] !== '' ? '<a class="s208-chat-open" href="' . esc_url($e['url']) . '">Đọc cả trận, đội hình và số liệu' . s208_icon('go', 18) . '</a>' : '');
}

function s208_ui_post(array $p): string
{
    return '<article class="s208-forward"><p>' . esc_html($p['cat']) . '</p><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><time datetime="' . esc_attr(s208_time('c', $p['ts'])) . '">' . esc_html(s208_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s208_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s208-sheetpage-head">' . s208_crumbs() . '<div class="s208-hello"><img src="' . esc_url(get_theme_file_uri('assets/img/mark.svg')) . '" alt="" width="44" height="44"><div class="s208-hello-say"><h1 class="s208-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s208-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . '</div></div>' . $side . '</header>';
}

function s208_group_head(array $group): string
{
    $l = $group['league'];
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    return '<header class="s208-family-head"><span class="s208-faceimg">' . (s208_league_mark($l) ?: s208_icon('ball', 20)) . '</span><h3 class="s208-family-name">' . $name . '</h3><span class="s208-family-count">' . esc_html(($l['country'] !== '' ? $l['country'] . ', ' : '') . count($group['items']) . ' trận') . '</span></header>';
}

function s208_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    foreach ($max ? array_slice($group['rows'], 0, $max) : $group['rows'] as $r) {
        $gd = (int) $r['gd'];
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s208-zone-' . $r['zone'][0] . '"' : '') . '><td class="s208-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s208_who($r['team']) . ($wide ? '<small>' . (int) $r['w'] . ' thắng, ' . (int) $r['d'] . ' hòa, ' . (int) $r['l'] . ' thua</small>' : '') . '</th><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? '<td class="s208-fullrow">' . (int) $r['gf'] . ':' . (int) $r['ga'] . '</td>' : '') . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td>' . ($wide ? '<td class="s208-fullrow">' . s208_form_marks($r['form']) . '</td>' : '') . '<td class="s208-rank-points"><b>' . (int) $r['pts'] . '</b></td></tr>';
    }
    return '<div class="s208-glide"><table class="s208-rank">' . ($group['name'] !== '' && preg_match('/^(?:Bảng|Hạng|Miền|Khu vực|Các đội) /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col"><abbr title="Thứ hạng">#</abbr></th><th scope="col">Đội</th><th scope="col">Trận</th>' . ($wide ? '<th scope="col" class="s208-fullrow">Bàn</th>' : '') . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th>' . ($wide ? '<th scope="col" class="s208-fullrow">5 trận</th>' : '') . '<th scope="col">Điểm</th></tr></thead><tbody>' . $rows . '</tbody></table></div>';
}
