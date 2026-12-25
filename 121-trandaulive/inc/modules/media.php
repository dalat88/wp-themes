<?php
defined('ABSPATH') || exit;

function s249_centre_card(array $m): string
{
    $e = $m['event'];
    $last = array_slice(array_reverse($m['events']), 0, 5);
    $play = s249_match_events(array('events' => $last) + $m);
    $keys = array_intersect_key($m['stats'], array('Ball Possession' => 1, 'Total Shots' => 1, 'Shots on Goal' => 1, 'Corner Kicks' => 1));
    return '<article class="s249-centre"' . s249_event_attrs($e) . '>' . s249_match_head($m) . '<div class="s249-centre-body">' . ($play !== '' ? $play : '<p class="s249-notehint">Nguồn chưa gửi diễn biến của trận này.</p>') . ($keys ? '<div>' . s249_match_stats(array('stats' => $keys)) . '</div>' : '') . '</div>' . ($e['url'] !== '' ? '<a class="s249-section-link" href="' . esc_url($e['url']) . '">Theo dõi trận này' . s249_icon('go', 16) . '</a>' : '') . '</article>';
}

function s249_centre(int $max = 4): array
{
    $live = s249_fb_live();
    $top = array_flip(S249_SITE['top_leagues']);
    $items = $live['items'];
    usort($items, fn ($a, $b) => array($top[$a['league']['id']] ?? 99, -$a['hot']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot']));
    $items = array_slice($items, 0, $max);
    S249_Feed::many(array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', $items));
    $out = array();
    foreach ($items as $e) {
        $m = s249_fb_match((int) $e['league']['id'], (int) $e['id']);
        S249_Feed::drop('football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json');
        if ($m['event']) {
            $m['event'] = $m['event']['state'] === 'live' ? $m['event'] : $e;
            $out[] = $m;
        }
    }
    return s249_list($out, $live) + array('all' => $live['items']);
}

function s249_view_centre(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s249_centre(4);
    $next = s249_fb_hot(16);
    $next['items'] = s249_event_pick($next['items'], 'ns');
    $html = $list['items'] ? '<div class="s249-centres">' . implode('', array_map('s249_centre_card', $list['items'])) . '</div>' . (count($list['all']) > count($list['items']) ? s249_section('Tất cả trận đang đá', s249_groups($list['all'])) : '') : s249_state($list, 'Lúc này không có trận nào đang đá. Trang tự làm mới khi bóng lăn.');
    $clips = s249_videos('live', 6);
    return array('html' => s249_live('centre', s249_stamp($list) . $html) . s249_section('Trận sắp bắt đầu', $next['items'] ? s249_by_day($next['items']) : '', s249_url('fixtures')) . s249_section('Video mới từ kênh chính chủ', $clips['items'] ? s249_video_grid($clips) : '', s249_url('highlights') ?: s249_url('video')) . '<p class="s249-notehint">Trang tường thuật bằng dữ liệu và không phát sóng trận đấu. Video nằm trên kênh YouTube của đơn vị giữ bản quyền.</p>', 'ttl' => 30);
}
