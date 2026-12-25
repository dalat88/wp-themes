<?php
defined('ABSPATH') || exit;

function s210_centre_card(array $m): string
{
    $e = $m['event'];
    $last = array_slice(array_reverse($m['events']), 0, 5);
    $play = s210_match_events(array('events' => $last) + $m);
    $keys = array_intersect_key($m['stats'], array('Ball Possession' => 1, 'Total Shots' => 1, 'Shots on Goal' => 1, 'Corner Kicks' => 1));
    return '<article class="s210-centre"' . s210_event_attrs($e) . '>' . s210_match_head($m) . '<div class="s210-centre-body">' . ($play !== '' ? $play : '<p class="s210-pointer">Nguồn chưa gửi diễn biến của trận này.</p>') . ($keys ? '<div>' . s210_match_stats(array('stats' => $keys)) . '</div>' : '') . '</div>' . ($e['url'] !== '' ? '<a class="s210-section-link" href="' . esc_url($e['url']) . '">Theo dõi trận này' . s210_icon('go', 16) . '</a>' : '') . '</article>';
}

function s210_centre(int $max = 4): array
{
    $live = s210_fb_live();
    $top = array_flip(S210_SITE['top_leagues']);
    $items = $live['items'];
    usort($items, fn ($a, $b) => array($top[$a['league']['id']] ?? 99, -$a['hot']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot']));
    $items = array_slice($items, 0, $max);
    S210_Feed::many(array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', $items));
    $out = array();
    foreach ($items as $e) {
        $m = s210_fb_match((int) $e['league']['id'], (int) $e['id']);
        S210_Feed::drop('football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json');
        if ($m['event']) {
            $m['event'] = $m['event']['state'] === 'live' ? $m['event'] : $e;
            $out[] = $m;
        }
    }
    return s210_list($out, $live) + array('all' => $live['items']);
}

function s210_view_centre(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s210_centre(4);
    $next = s210_fb_hot(16);
    $next['items'] = s210_event_pick($next['items'], 'ns');
    $html = $list['items'] ? '<div class="s210-centres">' . implode('', array_map('s210_centre_card', $list['items'])) . '</div>' . (count($list['all']) > count($list['items']) ? s210_section('Tất cả trận đang đá', s210_groups($list['all'])) : '') : s210_state($list, 'Lúc này không có trận nào đang đá. Trang tự làm mới khi bóng lăn.');
    $clips = s210_videos('live', 6);
    return array('html' => s210_live('centre', s210_stamp($list) . $html) . s210_section('Trận sắp bắt đầu', $next['items'] ? s210_by_day($next['items']) : '', s210_url('fixtures')) . s210_section('Video mới từ kênh chính chủ', $clips['items'] ? s210_video_grid($clips) : '', s210_url('highlights') ?: s210_url('video')) . '<p class="s210-pointer">Trang tường thuật bằng dữ liệu và không phát sóng trận đấu. Video nằm trên kênh YouTube của đơn vị giữ bản quyền.</p>', 'ttl' => 30);
}
