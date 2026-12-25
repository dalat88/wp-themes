<?php
defined('ABSPATH') || exit;

function s206_centre_card(array $m): string
{
    $e = $m['event'];
    $last = array_slice(array_reverse($m['events']), 0, 5);
    $play = s206_match_events(array('events' => $last) + $m);
    $keys = array_intersect_key($m['stats'], array('Ball Possession' => 1, 'Total Shots' => 1, 'Shots on Goal' => 1, 'Corner Kicks' => 1));
    return '<article class="s206-centre"' . s206_event_attrs($e) . '>' . s206_match_head($m) . '<div class="s206-centre-body">' . ($play !== '' ? $play : '<p class="s206-pointer">Nguồn chưa gửi diễn biến của trận này.</p>') . ($keys ? '<div>' . s206_match_stats(array('stats' => $keys)) . '</div>' : '') . '</div>' . ($e['url'] !== '' ? '<a class="s206-section-link" href="' . esc_url($e['url']) . '">Theo dõi trận này' . s206_icon('go', 16) . '</a>' : '') . '</article>';
}

function s206_centre(int $max = 4): array
{
    $live = s206_fb_live();
    $top = array_flip(S206_SITE['top_leagues']);
    $items = $live['items'];
    usort($items, fn ($a, $b) => array($top[$a['league']['id']] ?? 99, -$a['hot']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot']));
    $items = array_slice($items, 0, $max);
    S206_Feed::many(array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', $items));
    $out = array();
    foreach ($items as $e) {
        $m = s206_fb_match((int) $e['league']['id'], (int) $e['id']);
        S206_Feed::drop('football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json');
        if ($m['event']) {
            $m['event'] = $m['event']['state'] === 'live' ? $m['event'] : $e;
            $out[] = $m;
        }
    }
    return s206_list($out, $live) + array('all' => $live['items']);
}

function s206_view_centre(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s206_centre(4);
    $next = s206_fb_hot(16);
    $next['items'] = s206_event_pick($next['items'], 'ns');
    $html = $list['items'] ? '<div class="s206-centres">' . implode('', array_map('s206_centre_card', $list['items'])) . '</div>' . (count($list['all']) > count($list['items']) ? s206_section('Tất cả trận đang đá', s206_groups($list['all'])) : '') : s206_state($list, 'Lúc này không có trận nào đang đá. Trang tự làm mới khi bóng lăn.');
    $clips = s206_videos('live', 6);
    return array('html' => s206_live('centre', s206_stamp($list) . $html) . s206_section('Trận sắp bắt đầu', $next['items'] ? s206_by_day($next['items']) : '', s206_url('fixtures')) . s206_section('Video mới từ kênh chính chủ', $clips['items'] ? s206_video_grid($clips) : '', s206_url('highlights') ?: s206_url('video')) . '<p class="s206-pointer">Trang tường thuật bằng dữ liệu và không phát sóng trận đấu. Video nằm trên kênh YouTube của đơn vị giữ bản quyền.</p>', 'ttl' => 30);
}
