<?php
defined('ABSPATH') || exit;

function s295_videos(string $kind = 'live', int $max = 12, string $match = ''): array
{
    $feed = S295_Feed::get('football/video/' . ($kind === 'latest' ? 'live' : $kind) . '.json');
    $items = array();
    $rows = (array) ($feed['data']['items'] ?? array());
    if ($kind === 'latest') {
        $rows = array_merge($rows, (array) (S295_Feed::get('football/video/news.json')['data']['items'] ?? array()));
    }
    if ($kind === 'playlists') {
        $all = array();
        foreach ($rows as $list) {
            foreach ((array) ($list['videos'] ?? array()) as $v) {
                $all[] = $v + array('id' => $v['video_id'] ?? '', 'list' => $list['title'] ?? '');
            }
        }
        $rows = $all;
    }
    foreach ($rows as $v) {
        $id = (string) ($v['id'] ?? '');
        $title = trim((string) ($v['title'] ?? ''));
        if (!preg_match('/^[\w-]{11}$/', $id) || $title === '' || preg_match('/\b(?:mma|ufc|muay|boxing|futsal|golf|tennis|pickleball|volleyball|lion championship|bóng chuyền|bóng rổ|cầu lông)\b/iu', $title . ' ' . ($v['list'] ?? '')) || isset($items[$id]) || empty($v['embeddable']) || ($match !== '' && !preg_match('~' . $match . '~iu', $title . ' ' . ($v['list'] ?? '')))) {
            continue;
        }
        $time = 0;
        if (preg_match('/^PT(?:(\d+)H)?(?:(\d+)M)?(?:(\d+)S)?$/', (string) ($v['duration'] ?? ''), $m)) {
            $time = (int) ($m[1] ?? 0) * 3600 + (int) ($m[2] ?? 0) * 60 + (int) ($m[3] ?? 0);
        }
        $items[$id] = array('id' => $id, 'title' => $title, 'ts' => (int) strtotime((string) ($v['published_at'] ?? '')), 'time' => $time, 'length' => $time >= 3600 ? gmdate('G:i:s', $time) : (int) ($time / 60) . gmdate(':s', $time), 'image' => "https://i.ytimg.com/vi/$id/mqdefault.jpg", 'list' => (string) ($v['list'] ?? ''));
    }
    usort($items, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    return s295_list(array_slice($items, 0, $max), $feed);
}

function s295_video_card(array $v, string $class = ''): string
{
    return '<article class="s295-video' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><button type="button" class="s295-video-open" data-video="' . esc_attr($v['id']) . '" data-title="' . esc_attr($v['title']) . '"><img src="' . esc_url($v['image']) . '" alt="" width="320" height="180" loading="lazy" decoding="async"><span class="s295-video-play">' . s295_icon('play', 22) . '</span><span class="s295-video-time">' . esc_html($v['length']) . '</span></button><h3 class="s295-video-title">' . esc_html($v['title']) . '</h3><time class="s295-video-day" datetime="' . esc_attr(s295_time('c', $v['ts'])) . '">' . esc_html(s295_time('d/m/Y', $v['ts'])) . '</time></article>';
}

function s295_video_grid(array $list, string $empty = 'Nguồn video chưa có mục nào phù hợp.'): string
{
    return s295_state($list, $empty) . ($list['items'] ? '<div class="s295-video-grid">' . implode('', array_map('s295_video_card', $list['items'])) . '</div>' : '');
}
