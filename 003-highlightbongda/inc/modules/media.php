<?php
defined('ABSPATH') || exit;

function s244_clip_list(string $match, int $max, string $not = ''): array
{
    $found = array();
    foreach (array('live', 'news', 'playlists') as $kind) {
        $list = s244_videos($kind, 600, $match);
        foreach ($list['items'] as $v) {
            if ($not === '' || !preg_match('~' . $not . '~iu', $v['title'])) {
                $found[$v['id']] = $v;
            }
        }
    }
    usort($found, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    return array('state' => $found ? 'ok' : $list['state'], 'items' => array_slice($found, 0, $max)) + $list;
}

function s244_clips_named(string $words, int $max): array
{
    $found = array();
    foreach (array('live', 'news', 'playlists') as $kind) {
        $list = s244_videos($kind, 600);
        foreach ($list['items'] as $v) {
            if (preg_match("~\b(?:$words)\b~", mb_strtolower(remove_accents($v['title'])))) {
                $found[$v['id']] = $v;
            }
        }
    }
    usort($found, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    return array('state' => $found ? 'ok' : $list['state'], 'items' => array_slice($found, 0, $max)) + $list;
}

function s244_view_highlights(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $sets = (array) ($args['sets'] ?? array('Highlight mới nhất' => 'highlights?', 'Bàn thắng và pha bóng' => 'bàn thắng|siêu phẩm|ghi bàn|goals?\b|lập công|focus cam'));
    $html = '';
    $seen = array();
    $home = s244_home_league();
    if ($home) {
        $words = array();
        foreach (s244_fb_table($home)['items'] as $group) {
            $words = array_merge($words, array_map(fn ($row) => s244_clip_word($row['team']), $group['rows']));
        }
        $words = implode('|', array_unique(array_filter($words)));
        $list = $words !== '' ? s244_clips_named($words, 24) : array('items' => array());
        $seen = array_fill_keys(array_column($list['items'], 'id'), true);
        $html = $list['items'] ? s244_section('Video có các đội của giải', s244_video_grid($list)) : s244_gap('Chưa có video của giải này', 'Các kênh chính chủ trong nguồn chưa đăng clip nào nhắc tới các đội của giải. Dưới đây là clip của những giải khác.');
    }
    foreach ($sets as $name => $match) {
        $list = s244_clip_list((string) $match, 60);
        $list['items'] = array_slice(array_values(array_filter($list['items'], fn ($v) => !isset($seen[$v['id']]))), 0, 24);
        $seen += array_fill_keys(array_column($list['items'], 'id'), true);
        $html .= $list['items'] ? s244_section($home ? 'Giải khác: ' . s244_small_first((string) $name) : (string) $name, s244_video_grid($list)) : '';
    }
    return array('html' => ($html !== '' ? $html : s244_video_grid(s244_videos('live', 12))) . '<p class="s244-notehint">Video phát từ kênh YouTube của chủ sở hữu. Trang chỉ nhúng trình phát và không lưu bản sao.</p>', 'ttl' => 900);
}

function s244_view_replay(array $args, string $tail): ?array
{
    $day = s244_day_tail($tail, -10, 0);
    if ($day === '') {
        return null;
    }
    $rows = array();
    $list = array('items' => array(), 'state' => 'empty', 'at' => 0);
    foreach ($tail === '' ? array(0, -1, -2) : array(null) as $shift) {
        $feed = s244_fb_day($shift === null ? $day : s244_day($shift));
        $list = $feed['state'] === 'ok' ? $feed : $list;
        $items = s244_event_pick($feed['items'], 'ft');
        usort($items, fn ($a, $b) => $b['hot'] <=> $a['hot']);
        foreach (array_slice($items, 0, 80) as $e) {
            $clips = s244_clips_of($e, 3);
            if ($clips) {
                $rows[] = '<section class="s244-focus">' . s244_ui_event($e) . '<div class="s244-video-grid">' . implode('', array_map('s244_video_card', $clips)) . '</div></section>';
            }
        }
    }
    $more = s244_clip_list('highlights?', 9);
    return array(
        'html' => s244_day_nav(s244_view()['key'] ?: s244_view_key('replay'), $day, -10, 0) . ($rows ? implode('', $rows) : s244_gap('Chưa có video cho các trận này', 'Các kênh chính chủ trong nguồn chưa đăng video của trận nào trong khoảng ngày này. Dưới đây là những video mới nhất.')) . s244_section('Highlight mới đăng', $more['items'] ? s244_video_grid($more) : ''),
        'index' => (bool) $rows, 'ttl' => 900,
    ) + ($tail !== '' ? array('title' => 'Xem lại bóng đá ' . s244_weekday($day) . ' ' . s244_time('d/m/Y', s244_day_ts($day))) : array());
}
