<?php
defined('ABSPATH') || exit;

function s218_centre_card(array $m): string
{
    $e = $m['event'];
    $last = array_slice(array_reverse($m['events']), 0, 5);
    $play = s218_match_events(array('events' => $last) + $m);
    $keys = array_intersect_key($m['stats'], array('Ball Possession' => 1, 'Total Shots' => 1, 'Shots on Goal' => 1, 'Corner Kicks' => 1));
    return '<article class="s218-centre"' . s218_event_attrs($e) . '>' . s218_match_head($m) . '<div class="s218-centre-body">' . ($play !== '' ? $play : '<p class="s218-notehint">Nguồn chưa gửi diễn biến của trận này.</p>') . ($keys ? '<div>' . s218_match_stats(array('stats' => $keys)) . '</div>' : '') . '</div>' . ($e['url'] !== '' ? '<a class="s218-section-link" href="' . esc_url($e['url']) . '">Theo dõi trận này' . s218_icon('go', 16) . '</a>' : '') . '</article>';
}

function s218_centre(int $max = 4): array
{
    $live = s218_fb_live();
    $top = array_flip(S218_SITE['top_leagues']);
    $items = $live['items'];
    usort($items, fn ($a, $b) => array($top[$a['league']['id']] ?? 99, -$a['hot']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot']));
    $items = array_slice($items, 0, $max);
    S218_Feed::many(array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', $items));
    $out = array();
    foreach ($items as $e) {
        $m = s218_fb_match((int) $e['league']['id'], (int) $e['id']);
        S218_Feed::drop('football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json');
        if ($m['event']) {
            $m['event'] = $m['event']['state'] === 'live' ? $m['event'] : $e;
            $out[] = $m;
        }
    }
    return s218_list($out, $live) + array('all' => $live['items']);
}

function s218_view_centre(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s218_centre(4);
    $next = s218_fb_hot(16);
    $next['items'] = s218_event_pick($next['items'], 'ns');
    $html = $list['items'] ? '<div class="s218-centres">' . implode('', array_map('s218_centre_card', $list['items'])) . '</div>' . (count($list['all']) > count($list['items']) ? s218_section('Tất cả trận đang đá', s218_groups($list['all'])) : '') : s218_state($list, 'Lúc này không có trận nào đang đá. Trang tự làm mới khi bóng lăn.');
    $clips = s218_videos('live', 6);
    return array('html' => s218_live('centre', s218_stamp($list) . $html) . s218_section('Trận sắp bắt đầu', $next['items'] ? s218_by_day($next['items']) : '', s218_url('fixtures')) . s218_section('Video mới từ kênh chính chủ', $clips['items'] ? s218_video_grid($clips) : '', s218_url('highlights') ?: s218_url('video')) . '<p class="s218-notehint">Trang tường thuật bằng dữ liệu và không phát sóng trận đấu. Video nằm trên kênh YouTube của đơn vị giữ bản quyền.</p>', 'ttl' => 30);
}
