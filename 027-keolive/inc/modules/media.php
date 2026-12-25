<?php
defined('ABSPATH') || exit;

function s227_centre_card(array $m): string
{
    $e = $m['event'];
    $last = array_slice(array_reverse($m['events']), 0, 5);
    $play = s227_match_events(array('events' => $last) + $m);
    $keys = array_intersect_key($m['stats'], array('Ball Possession' => 1, 'Total Shots' => 1, 'Shots on Goal' => 1, 'Corner Kicks' => 1));
    return '<article class="s227-centre"' . s227_event_attrs($e) . '>' . s227_match_head($m) . '<div class="s227-centre-body">' . ($play !== '' ? $play : '<p class="s227-clue">Nguồn chưa gửi diễn biến của trận này.</p>') . ($keys ? '<div>' . s227_match_stats(array('stats' => $keys)) . '</div>' : '') . '</div>' . ($e['url'] !== '' ? '<a class="s227-section-link" href="' . esc_url($e['url']) . '">Theo dõi trận này' . s227_icon('go', 16) . '</a>' : '') . '</article>';
}

function s227_centre(int $max = 4): array
{
    $live = s227_fb_live();
    $top = array_flip(S227_SITE['top_leagues']);
    $items = $live['items'];
    usort($items, fn ($a, $b) => array($top[$a['league']['id']] ?? 99, -$a['hot']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot']));
    $items = array_slice($items, 0, $max);
    S227_Feed::many(array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', $items));
    $out = array();
    foreach ($items as $e) {
        $m = s227_fb_match((int) $e['league']['id'], (int) $e['id']);
        S227_Feed::drop('football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json');
        if ($m['event']) {
            $m['event'] = $m['event']['state'] === 'live' ? $m['event'] : $e;
            $out[] = $m;
        }
    }
    return s227_list($out, $live) + array('all' => $live['items']);
}

function s227_view_centre(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s227_centre(4);
    $next = s227_fb_hot(16);
    $next['items'] = s227_event_pick($next['items'], 'ns');
    $html = $list['items'] ? '<div class="s227-centres">' . implode('', array_map('s227_centre_card', $list['items'])) . '</div>' . (count($list['all']) > count($list['items']) ? s227_section('Tất cả trận đang đá', s227_groups($list['all'])) : '') : s227_state($list, 'Lúc này không có trận nào đang đá. Trang tự làm mới khi bóng lăn.');
    $clips = s227_videos('live', 6);
    return array('html' => s227_live('centre', s227_stamp($list) . $html) . s227_section('Trận sắp bắt đầu', $next['items'] ? s227_by_day($next['items']) : '', s227_url('fixtures')) . s227_section('Video mới từ kênh chính chủ', $clips['items'] ? s227_video_grid($clips) : '', s227_url('highlights') ?: s227_url('video')) . '<p class="s227-clue">Trang tường thuật bằng dữ liệu và không phát sóng trận đấu. Video nằm trên kênh YouTube của đơn vị giữ bản quyền.</p>', 'ttl' => 30);
}
