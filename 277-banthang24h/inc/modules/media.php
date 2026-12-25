<?php
defined('ABSPATH') || exit;

function s246_clip_list(string $match, int $max, string $not = ''): array
{
    $found = array();
    foreach (array('live', 'news', 'playlists') as $kind) {
        $list = s246_videos($kind, 600, $match);
        foreach ($list['items'] as $v) {
            if ($not === '' || !preg_match('~' . $not . '~iu', $v['title'])) {
                $found[$v['id']] = $v;
            }
        }
    }
    usort($found, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    return array('state' => $found ? 'ok' : $list['state'], 'items' => array_slice($found, 0, $max)) + $list;
}

function s246_clips_named(string $words, int $max): array
{
    $found = array();
    foreach (array('live', 'news', 'playlists') as $kind) {
        $list = s246_videos($kind, 600);
        foreach ($list['items'] as $v) {
            if (preg_match("~\b(?:$words)\b~", mb_strtolower(remove_accents($v['title'])))) {
                $found[$v['id']] = $v;
            }
        }
    }
    usort($found, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    return array('state' => $found ? 'ok' : $list['state'], 'items' => array_slice($found, 0, $max)) + $list;
}

function s246_view_highlights(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $sets = (array) ($args['sets'] ?? array('Highlight mới nhất' => 'highlights?', 'Bàn thắng và pha bóng' => 'bàn thắng|siêu phẩm|ghi bàn|goals?\b|lập công|focus cam'));
    $html = '';
    $seen = array();
    $home = s246_home_league();
    if ($home) {
        $words = array();
        foreach (s246_fb_table($home)['items'] as $group) {
            $words = array_merge($words, array_map(fn ($row) => s246_clip_word($row['team']), $group['rows']));
        }
        $words = implode('|', array_unique(array_filter($words)));
        $list = $words !== '' ? s246_clips_named($words, 24) : array('items' => array());
        $seen = array_fill_keys(array_column($list['items'], 'id'), true);
        $html = $list['items'] ? s246_section('Video có các đội của giải', s246_video_grid($list)) : s246_gap('Chưa có video của giải này', 'Các kênh chính chủ trong nguồn chưa đăng clip nào nhắc tới các đội của giải. Dưới đây là clip của những giải khác.');
    }
    foreach ($sets as $name => $match) {
        $list = s246_clip_list((string) $match, 60);
        $list['items'] = array_slice(array_values(array_filter($list['items'], fn ($v) => !isset($seen[$v['id']]))), 0, 24);
        $seen += array_fill_keys(array_column($list['items'], 'id'), true);
        $html .= $list['items'] ? s246_section($home ? 'Giải khác: ' . s246_small_first((string) $name) : (string) $name, s246_video_grid($list)) : '';
    }
    return array('html' => ($html !== '' ? $html : s246_video_grid(s246_videos('live', 12))) . '<p class="s246-pointer">Video phát từ kênh YouTube của chủ sở hữu. Trang chỉ nhúng trình phát và không lưu bản sao.</p>', 'ttl' => 900);
}

function s246_view_replay(array $args, string $tail): ?array
{
    $day = s246_day_tail($tail, -10, 0);
    if ($day === '') {
        return null;
    }
    $rows = array();
    $list = array('items' => array(), 'state' => 'empty', 'at' => 0);
    foreach ($tail === '' ? array(0, -1, -2) : array(null) as $shift) {
        $feed = s246_fb_day($shift === null ? $day : s246_day($shift));
        $list = $feed['state'] === 'ok' ? $feed : $list;
        $items = s246_event_pick($feed['items'], 'ft');
        usort($items, fn ($a, $b) => $b['hot'] <=> $a['hot']);
        foreach (array_slice($items, 0, 80) as $e) {
            $clips = s246_clips_of($e, 3);
            if ($clips) {
                $rows[] = '<section class="s246-focus">' . s246_ui_event($e) . '<div class="s246-video-grid">' . implode('', array_map('s246_video_card', $clips)) . '</div></section>';
            }
        }
    }
    $more = s246_clip_list('highlights?', 9);
    return array(
        'html' => s246_day_nav(s246_view()['key'] ?: s246_view_key('replay'), $day, -10, 0) . ($rows ? implode('', $rows) : s246_gap('Chưa có video cho các trận này', 'Các kênh chính chủ trong nguồn chưa đăng video của trận nào trong khoảng ngày này. Dưới đây là những video mới nhất.')) . s246_section('Highlight mới đăng', $more['items'] ? s246_video_grid($more) : ''),
        'index' => (bool) $rows, 'ttl' => 900,
    ) + ($tail !== '' ? array('title' => 'Xem lại bóng đá ' . s246_weekday($day) . ' ' . s246_time('d/m/Y', s246_day_ts($day))) : array());
}
