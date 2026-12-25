<?php
defined('ABSPATH') || exit;

function s248_centre_card(array $m): string
{
    $e = $m['event'];
    $last = array_slice(array_reverse($m['events']), 0, 5);
    $play = s248_match_events(array('events' => $last) + $m);
    $keys = array_intersect_key($m['stats'], array('Ball Possession' => 1, 'Total Shots' => 1, 'Shots on Goal' => 1, 'Corner Kicks' => 1));
    return '<article class="s248-centre"' . s248_event_attrs($e) . '>' . s248_match_head($m) . '<div class="s248-centre-body">' . ($play !== '' ? $play : '<p class="s248-clue">Nguồn chưa gửi diễn biến của trận này.</p>') . ($keys ? '<div>' . s248_match_stats(array('stats' => $keys)) . '</div>' : '') . '</div>' . ($e['url'] !== '' ? '<a class="s248-section-link" href="' . esc_url($e['url']) . '">Theo dõi trận này' . s248_icon('go', 16) . '</a>' : '') . '</article>';
}

function s248_centre(int $max = 4): array
{
    $live = s248_fb_live();
    $top = array_flip(S248_SITE['top_leagues']);
    $items = $live['items'];
    usort($items, fn ($a, $b) => array($top[$a['league']['id']] ?? 99, -$a['hot']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot']));
    $items = array_slice($items, 0, $max);
    S248_Feed::many(array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', $items));
    $out = array();
    foreach ($items as $e) {
        $m = s248_fb_match((int) $e['league']['id'], (int) $e['id']);
        S248_Feed::drop('football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json');
        if ($m['event']) {
            $m['event'] = $m['event']['state'] === 'live' ? $m['event'] : $e;
            $out[] = $m;
        }
    }
    return s248_list($out, $live) + array('all' => $live['items']);
}

function s248_view_centre(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s248_centre(4);
    $next = s248_fb_hot(16);
    $next['items'] = s248_event_pick($next['items'], 'ns');
    $html = $list['items'] ? '<div class="s248-centres">' . implode('', array_map('s248_centre_card', $list['items'])) . '</div>' . (count($list['all']) > count($list['items']) ? s248_section('Tất cả trận đang đá', s248_groups($list['all'])) : '') : s248_state($list, 'Lúc này không có trận nào đang đá. Trang tự làm mới khi bóng lăn.');
    $clips = s248_videos('live', 6);
    return array('html' => s248_live('centre', s248_stamp($list) . $html) . s248_section('Trận sắp bắt đầu', $next['items'] ? s248_by_day($next['items']) : '', s248_url('fixtures')) . s248_section('Video mới từ kênh chính chủ', $clips['items'] ? s248_video_grid($clips) : '', s248_url('highlights') ?: s248_url('video')) . '<p class="s248-clue">Trang tường thuật bằng dữ liệu và không phát sóng trận đấu. Video nằm trên kênh YouTube của đơn vị giữ bản quyền.</p>', 'ttl' => 30);
}

function s248_clip_list(string $match, int $max, string $not = ''): array
{
    $found = array();
    foreach (array('live', 'news', 'playlists') as $kind) {
        $list = s248_videos($kind, 600, $match);
        foreach ($list['items'] as $v) {
            if ($not === '' || !preg_match('~' . $not . '~iu', $v['title'])) {
                $found[$v['id']] = $v;
            }
        }
    }
    usort($found, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    return array('state' => $found ? 'ok' : $list['state'], 'items' => array_slice($found, 0, $max)) + $list;
}

function s248_clips_named(string $words, int $max): array
{
    $found = array();
    foreach (array('live', 'news', 'playlists') as $kind) {
        $list = s248_videos($kind, 600);
        foreach ($list['items'] as $v) {
            if (preg_match("~\b(?:$words)\b~", mb_strtolower(remove_accents($v['title'])))) {
                $found[$v['id']] = $v;
            }
        }
    }
    usort($found, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    return array('state' => $found ? 'ok' : $list['state'], 'items' => array_slice($found, 0, $max)) + $list;
}

function s248_view_highlights(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $sets = (array) ($args['sets'] ?? array('Highlight mới nhất' => 'highlights?', 'Bàn thắng và pha bóng' => 'bàn thắng|siêu phẩm|ghi bàn|goals?\b|lập công|focus cam'));
    $html = '';
    $seen = array();
    $home = s248_home_league();
    if ($home) {
        $words = array();
        foreach (s248_fb_table($home)['items'] as $group) {
            $words = array_merge($words, array_map(fn ($row) => s248_clip_word($row['team']), $group['rows']));
        }
        $words = implode('|', array_unique(array_filter($words)));
        $list = $words !== '' ? s248_clips_named($words, 24) : array('items' => array());
        $seen = array_fill_keys(array_column($list['items'], 'id'), true);
        $html = $list['items'] ? s248_section('Video có các đội của giải', s248_video_grid($list)) : s248_gap('Chưa có video của giải này', 'Các kênh chính chủ trong nguồn chưa đăng clip nào nhắc tới các đội của giải. Dưới đây là clip của những giải khác.');
    }
    foreach ($sets as $name => $match) {
        $list = s248_clip_list((string) $match, 60);
        $list['items'] = array_slice(array_values(array_filter($list['items'], fn ($v) => !isset($seen[$v['id']]))), 0, 24);
        $seen += array_fill_keys(array_column($list['items'], 'id'), true);
        $html .= $list['items'] ? s248_section($home ? 'Giải khác: ' . s248_small_first((string) $name) : (string) $name, s248_video_grid($list)) : '';
    }
    return array('html' => ($html !== '' ? $html : s248_video_grid(s248_videos('live', 12))) . '<p class="s248-clue">Video phát từ kênh YouTube của chủ sở hữu. Trang chỉ nhúng trình phát và không lưu bản sao.</p>', 'ttl' => 900);
}

function s248_view_replay(array $args, string $tail): ?array
{
    $day = s248_day_tail($tail, -10, 0);
    if ($day === '') {
        return null;
    }
    $rows = array();
    $list = array('items' => array(), 'state' => 'empty', 'at' => 0);
    foreach ($tail === '' ? array(0, -1, -2) : array(null) as $shift) {
        $feed = s248_fb_day($shift === null ? $day : s248_day($shift));
        $list = $feed['state'] === 'ok' ? $feed : $list;
        $items = s248_event_pick($feed['items'], 'ft');
        usort($items, fn ($a, $b) => $b['hot'] <=> $a['hot']);
        foreach (array_slice($items, 0, 80) as $e) {
            $clips = s248_clips_of($e, 3);
            if ($clips) {
                $rows[] = '<section class="s248-focus">' . s248_ui_event($e) . '<div class="s248-video-grid">' . implode('', array_map('s248_video_card', $clips)) . '</div></section>';
            }
        }
    }
    $more = s248_clip_list('highlights?', 9);
    return array(
        'html' => s248_day_nav(s248_view()['key'] ?: s248_view_key('replay'), $day, -10, 0) . ($rows ? implode('', $rows) : s248_gap('Chưa có video cho các trận này', 'Các kênh chính chủ trong nguồn chưa đăng video của trận nào trong khoảng ngày này. Dưới đây là những video mới nhất.')) . s248_section('Highlight mới đăng', $more['items'] ? s248_video_grid($more) : ''),
        'index' => (bool) $rows, 'ttl' => 900,
    ) + ($tail !== '' ? array('title' => 'Xem lại bóng đá ' . s248_weekday($day) . ' ' . s248_time('d/m/Y', s248_day_ts($day))) : array());
}

function s248_view_air(array $args, string $tail): ?array
{
    $day = s248_day_tail($tail, 0, 6);
    if ($day === '') {
        return null;
    }
    $list = s248_fb_day($day);
    $top = array_flip(S248_SITE['top_leagues']);
    $items = array_values(array_filter($list['items'], fn ($e) => isset($top[$e['league']['id']]) || $e['hot'] >= 60));
    $items = $items ?: array_slice($list['items'], 0, 40);
    usort($items, fn ($a, $b) => array($a['ts'], $a['id']) <=> array($b['ts'], $b['id']));
    $parts = array('Sáng' => array(5, 11), 'Chiều' => array(11, 18), 'Tối' => array(18, 23), 'Đêm và rạng sáng' => array(23, 29));
    $html = '';
    foreach ($parts as $name => [$from, $to]) {
        $set = array_values(array_filter($items, function ($e) use ($from, $to) {
            $hour = (int) s248_time('G', $e['ts']);
            return ($hour >= $from && $hour < $to) || ($hour + 24 >= $from && $hour + 24 < $to);
        }));
        $html .= $set ? s248_section($name, '<div class="s248-assembly-list">' . implode('', array_map('s248_ui_event', $set)) . '</div>') : '';
    }
    return array(
        'html' => s248_day_nav(s248_view()['key'] ?: s248_view_key('air'), $day, 0, 6) . s248_live('air', s248_stamp($list) . ($html !== '' ? $html : s248_none($list, 'Nguồn chưa xếp trận nào cho ngày này.')), $day === s248_day(), $day) . s248_gap('Về kênh phát', 'Nguồn dữ liệu không gửi tên kênh truyền hình, nên trang chỉ ghi giờ bóng lăn và không đoán kênh. Hãy xem lịch của đơn vị giữ bản quyền giải đó.'),
        'index' => $html !== '', 'ttl' => 300,
    ) + ($tail !== '' ? array('title' => 'Lịch phát sóng bóng đá ' . s248_weekday($day) . ' ' . s248_time('d/m/Y', s248_day_ts($day))) : array());
}
