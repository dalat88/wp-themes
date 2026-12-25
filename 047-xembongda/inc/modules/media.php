<?php
defined('ABSPATH') || exit;

function s242_centre_card(array $m): string
{
    $e = $m['event'];
    $last = array_slice(array_reverse($m['events']), 0, 5);
    $play = s242_match_events(array('events' => $last) + $m);
    $keys = array_intersect_key($m['stats'], array('Ball Possession' => 1, 'Total Shots' => 1, 'Shots on Goal' => 1, 'Corner Kicks' => 1));
    return '<article class="s242-centre"' . s242_event_attrs($e) . '>' . s242_match_head($m) . '<div class="s242-centre-body">' . ($play !== '' ? $play : '<p class="s242-guideline">Nguồn chưa gửi diễn biến của trận này.</p>') . ($keys ? '<div>' . s242_match_stats(array('stats' => $keys)) . '</div>' : '') . '</div>' . ($e['url'] !== '' ? '<a class="s242-section-link" href="' . esc_url($e['url']) . '">Theo dõi trận này' . s242_icon('go', 16) . '</a>' : '') . '</article>';
}

function s242_centre(int $max = 4): array
{
    $live = s242_fb_live();
    $top = array_flip(S242_SITE['top_leagues']);
    $items = $live['items'];
    usort($items, fn ($a, $b) => array($top[$a['league']['id']] ?? 99, -$a['hot']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot']));
    $items = array_slice($items, 0, $max);
    S242_Feed::many(array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', $items));
    $out = array();
    foreach ($items as $e) {
        $m = s242_fb_match((int) $e['league']['id'], (int) $e['id']);
        S242_Feed::drop('football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json');
        if ($m['event']) {
            $m['event'] = $m['event']['state'] === 'live' ? $m['event'] : $e;
            $out[] = $m;
        }
    }
    return s242_list($out, $live) + array('all' => $live['items']);
}

function s242_view_centre(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s242_centre(4);
    $next = s242_fb_hot(16);
    $next['items'] = s242_event_pick($next['items'], 'ns');
    $html = $list['items'] ? '<div class="s242-centres">' . implode('', array_map('s242_centre_card', $list['items'])) . '</div>' . (count($list['all']) > count($list['items']) ? s242_section('Tất cả trận đang đá', s242_groups($list['all'])) : '') : s242_state($list, 'Lúc này không có trận nào đang đá. Trang tự làm mới khi bóng lăn.');
    $clips = s242_videos('live', 6);
    return array('html' => s242_live('centre', s242_stamp($list) . $html) . s242_section('Trận sắp bắt đầu', $next['items'] ? s242_by_day($next['items']) : '', s242_url('fixtures')) . s242_section('Video mới từ kênh chính chủ', $clips['items'] ? s242_video_grid($clips) : '', s242_url('highlights') ?: s242_url('video')) . '<p class="s242-guideline">Trang tường thuật bằng dữ liệu và không phát sóng trận đấu. Video nằm trên kênh YouTube của đơn vị giữ bản quyền.</p>', 'ttl' => 30);
}

function s242_clip_list(string $match, int $max, string $not = ''): array
{
    $found = array();
    foreach (array('live', 'news', 'playlists') as $kind) {
        $list = s242_videos($kind, 600, $match);
        foreach ($list['items'] as $v) {
            if ($not === '' || !preg_match('~' . $not . '~iu', $v['title'])) {
                $found[$v['id']] = $v;
            }
        }
    }
    usort($found, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    return array('state' => $found ? 'ok' : $list['state'], 'items' => array_slice($found, 0, $max)) + $list;
}

function s242_clips_named(string $words, int $max): array
{
    $found = array();
    foreach (array('live', 'news', 'playlists') as $kind) {
        $list = s242_videos($kind, 600);
        foreach ($list['items'] as $v) {
            if (preg_match("~\b(?:$words)\b~", mb_strtolower(remove_accents($v['title'])))) {
                $found[$v['id']] = $v;
            }
        }
    }
    usort($found, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    return array('state' => $found ? 'ok' : $list['state'], 'items' => array_slice($found, 0, $max)) + $list;
}

function s242_view_highlights(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $sets = (array) ($args['sets'] ?? array('Highlight mới nhất' => 'highlights?', 'Bàn thắng và pha bóng' => 'bàn thắng|siêu phẩm|ghi bàn|goals?\b|lập công|focus cam'));
    $html = '';
    $seen = array();
    $home = s242_home_league();
    if ($home) {
        $words = array();
        foreach (s242_fb_table($home)['items'] as $group) {
            $words = array_merge($words, array_map(fn ($row) => s242_clip_word($row['team']), $group['rows']));
        }
        $words = implode('|', array_unique(array_filter($words)));
        $list = $words !== '' ? s242_clips_named($words, 24) : array('items' => array());
        $seen = array_fill_keys(array_column($list['items'], 'id'), true);
        $html = $list['items'] ? s242_section('Video có các đội của giải', s242_video_grid($list)) : s242_gap('Chưa có video của giải này', 'Các kênh chính chủ trong nguồn chưa đăng clip nào nhắc tới các đội của giải. Dưới đây là clip của những giải khác.');
    }
    foreach ($sets as $name => $match) {
        $list = s242_clip_list((string) $match, 60);
        $list['items'] = array_slice(array_values(array_filter($list['items'], fn ($v) => !isset($seen[$v['id']]))), 0, 24);
        $seen += array_fill_keys(array_column($list['items'], 'id'), true);
        $html .= $list['items'] ? s242_section($home ? 'Giải khác: ' . s242_small_first((string) $name) : (string) $name, s242_video_grid($list)) : '';
    }
    return array('html' => ($html !== '' ? $html : s242_video_grid(s242_videos('live', 12))) . '<p class="s242-guideline">Video phát từ kênh YouTube của chủ sở hữu. Trang chỉ nhúng trình phát và không lưu bản sao.</p>', 'ttl' => 900);
}

function s242_view_air(array $args, string $tail): ?array
{
    $day = s242_day_tail($tail, 0, 6);
    if ($day === '') {
        return null;
    }
    $list = s242_fb_day($day);
    $top = array_flip(S242_SITE['top_leagues']);
    $items = array_values(array_filter($list['items'], fn ($e) => isset($top[$e['league']['id']]) || $e['hot'] >= 60));
    $items = $items ?: array_slice($list['items'], 0, 40);
    usort($items, fn ($a, $b) => array($a['ts'], $a['id']) <=> array($b['ts'], $b['id']));
    $parts = array('Sáng' => array(5, 11), 'Chiều' => array(11, 18), 'Tối' => array(18, 23), 'Đêm và rạng sáng' => array(23, 29));
    $html = '';
    foreach ($parts as $name => [$from, $to]) {
        $set = array_values(array_filter($items, function ($e) use ($from, $to) {
            $hour = (int) s242_time('G', $e['ts']);
            return ($hour >= $from && $hour < $to) || ($hour + 24 >= $from && $hour + 24 < $to);
        }));
        $html .= $set ? s242_section($name, '<div class="s242-pool-list">' . implode('', array_map('s242_ui_event', $set)) . '</div>') : '';
    }
    return array(
        'html' => s242_day_nav(s242_view()['key'] ?: s242_view_key('air'), $day, 0, 6) . s242_live('air', s242_stamp($list) . ($html !== '' ? $html : s242_none($list, 'Nguồn chưa xếp trận nào cho ngày này.')), $day === s242_day(), $day) . s242_gap('Về kênh phát', 'Nguồn dữ liệu không gửi tên kênh truyền hình, nên trang chỉ ghi giờ bóng lăn và không đoán kênh. Hãy xem lịch của đơn vị giữ bản quyền giải đó.'),
        'index' => $html !== '', 'ttl' => 300,
    ) + ($tail !== '' ? array('title' => 'Lịch phát sóng bóng đá ' . s242_weekday($day) . ' ' . s242_time('d/m/Y', s242_day_ts($day))) : array());
}
