<?php
defined('ABSPATH') || exit;

function s202_centre_card(array $m): string
{
    $e = $m['event'];
    $last = array_slice(array_reverse($m['events']), 0, 5);
    $play = s202_match_events(array('events' => $last) + $m);
    $keys = array_intersect_key($m['stats'], array('Ball Possession' => 1, 'Total Shots' => 1, 'Shots on Goal' => 1, 'Corner Kicks' => 1));
    return '<article class="s202-centre"' . s202_event_attrs($e) . '>' . s202_match_head($m) . '<div class="s202-centre-body">' . ($play !== '' ? $play : '<p class="s202-helpline">Nguồn chưa gửi diễn biến của trận này.</p>') . ($keys ? '<div>' . s202_match_stats(array('stats' => $keys)) . '</div>' : '') . '</div>' . ($e['url'] !== '' ? '<a class="s202-section-link" href="' . esc_url($e['url']) . '">Theo dõi trận này' . s202_icon('go', 16) . '</a>' : '') . '</article>';
}

function s202_centre(int $max = 4): array
{
    $live = s202_fb_live();
    $top = array_flip(S202_SITE['top_leagues']);
    $items = $live['items'];
    usort($items, fn ($a, $b) => array($top[$a['league']['id']] ?? 99, -$a['hot']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot']));
    $items = array_slice($items, 0, $max);
    S202_Feed::many(array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', $items));
    $out = array();
    foreach ($items as $e) {
        $m = s202_fb_match((int) $e['league']['id'], (int) $e['id']);
        S202_Feed::drop('football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json');
        if ($m['event']) {
            $m['event'] = $m['event']['state'] === 'live' ? $m['event'] : $e;
            $out[] = $m;
        }
    }
    return s202_list($out, $live) + array('all' => $live['items']);
}

function s202_view_centre(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s202_centre(4);
    $next = s202_fb_hot(16);
    $next['items'] = s202_event_pick($next['items'], 'ns');
    $html = $list['items'] ? '<div class="s202-centres">' . implode('', array_map('s202_centre_card', $list['items'])) . '</div>' . (count($list['all']) > count($list['items']) ? s202_section('Tất cả trận đang đá', s202_groups($list['all'])) : '') : s202_state($list, 'Lúc này không có trận nào đang đá. Trang tự làm mới khi bóng lăn.');
    $clips = s202_videos('live', 6);
    return array('html' => s202_live('centre', s202_stamp($list) . $html) . s202_section('Trận sắp bắt đầu', $next['items'] ? s202_by_day($next['items']) : '', s202_url('fixtures')) . s202_section('Video mới từ kênh chính chủ', $clips['items'] ? s202_video_grid($clips) : '', s202_url('highlights') ?: s202_url('video')) . '<p class="s202-helpline">Trang tường thuật bằng dữ liệu và không phát sóng trận đấu. Video nằm trên kênh YouTube của đơn vị giữ bản quyền.</p>', 'ttl' => 30);
}

function s202_clip_list(string $match, int $max, string $not = ''): array
{
    $found = array();
    foreach (array('live', 'news', 'playlists') as $kind) {
        $list = s202_videos($kind, 600, $match);
        foreach ($list['items'] as $v) {
            if ($not === '' || !preg_match('~' . $not . '~iu', $v['title'])) {
                $found[$v['id']] = $v;
            }
        }
    }
    usort($found, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    return array('state' => $found ? 'ok' : $list['state'], 'items' => array_slice($found, 0, $max)) + $list;
}
