<?php
defined('ABSPATH') || exit;

function s205_clip_list(string $match, int $max, string $not = ''): array
{
    $found = array();
    foreach (array('live', 'news', 'playlists') as $kind) {
        $list = s205_videos($kind, 600, $match);
        foreach ($list['items'] as $v) {
            if ($not === '' || !preg_match('~' . $not . '~iu', $v['title'])) {
                $found[$v['id']] = $v;
            }
        }
    }
    usort($found, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    return array('state' => $found ? 'ok' : $list['state'], 'items' => array_slice($found, 0, $max)) + $list;
}

function s205_view_replay(array $args, string $tail): ?array
{
    $day = s205_day_tail($tail, -10, 0);
    if ($day === '') {
        return null;
    }
    $rows = array();
    $list = array('items' => array(), 'state' => 'empty', 'at' => 0);
    foreach ($tail === '' ? array(0, -1, -2) : array(null) as $shift) {
        $feed = s205_fb_day($shift === null ? $day : s205_day($shift));
        $list = $feed['state'] === 'ok' ? $feed : $list;
        $items = s205_event_pick($feed['items'], 'ft');
        usort($items, fn ($a, $b) => $b['hot'] <=> $a['hot']);
        foreach (array_slice($items, 0, 80) as $e) {
            $clips = s205_clips_of($e, 3);
            if ($clips) {
                $rows[] = '<section class="s205-focus">' . s205_ui_event($e) . '<div class="s205-video-grid">' . implode('', array_map('s205_video_card', $clips)) . '</div></section>';
            }
        }
    }
    $more = s205_clip_list('highlights?', 9);
    return array(
        'html' => s205_day_nav(s205_view()['key'] ?: s205_view_key('replay'), $day, -10, 0) . ($rows ? implode('', $rows) : s205_gap('Chưa có video cho các trận này', 'Các kênh chính chủ trong nguồn chưa đăng video của trận nào trong khoảng ngày này. Dưới đây là những video mới nhất.')) . s205_section('Highlight mới đăng', $more['items'] ? s205_video_grid($more) : ''),
        'index' => (bool) $rows, 'ttl' => 900,
    ) + ($tail !== '' ? array('title' => 'Xem lại bóng đá ' . s205_weekday($day) . ' ' . s205_time('d/m/Y', s205_day_ts($day))) : array());
}
