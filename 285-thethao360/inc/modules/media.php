<?php
defined('ABSPATH') || exit;

function s257_centre_card(array $m): string
{
    $e = $m['event'];
    $last = array_slice(array_reverse($m['events']), 0, 5);
    $play = s257_match_events(array('events' => $last) + $m);
    $keys = array_intersect_key($m['stats'], array('Ball Possession' => 1, 'Total Shots' => 1, 'Shots on Goal' => 1, 'Corner Kicks' => 1));
    return '<article class="s257-centre"' . s257_event_attrs($e) . '>' . s257_match_head($m) . '<div class="s257-centre-body">' . ($play !== '' ? $play : '<p class="s257-pointer">Nguồn chưa gửi diễn biến của trận này.</p>') . ($keys ? '<div>' . s257_match_stats(array('stats' => $keys)) . '</div>' : '') . '</div>' . ($e['url'] !== '' ? '<a class="s257-section-link" href="' . esc_url($e['url']) . '">Theo dõi trận này' . s257_icon('go', 16) . '</a>' : '') . '</article>';
}

function s257_centre(int $max = 4): array
{
    $live = s257_fb_live();
    $top = array_flip(S257_SITE['top_leagues']);
    $items = $live['items'];
    usort($items, fn ($a, $b) => array($top[$a['league']['id']] ?? 99, -$a['hot']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot']));
    $items = array_slice($items, 0, $max);
    S257_Feed::many(array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', $items));
    $out = array();
    foreach ($items as $e) {
        $m = s257_fb_match((int) $e['league']['id'], (int) $e['id']);
        S257_Feed::drop('football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json');
        if ($m['event']) {
            $m['event'] = $m['event']['state'] === 'live' ? $m['event'] : $e;
            $out[] = $m;
        }
    }
    return s257_list($out, $live) + array('all' => $live['items']);
}

function s257_view_centre(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s257_centre(4);
    $next = s257_fb_hot(16);
    $next['items'] = s257_event_pick($next['items'], 'ns');
    $html = $list['items'] ? '<div class="s257-centres">' . implode('', array_map('s257_centre_card', $list['items'])) . '</div>' . (count($list['all']) > count($list['items']) ? s257_section('Tất cả trận đang đá', s257_groups($list['all'])) : '') : s257_state($list, 'Lúc này không có trận nào đang đá. Trang tự làm mới khi bóng lăn.');
    $clips = s257_videos('live', 6);
    return array('html' => s257_live('centre', s257_stamp($list) . $html) . s257_section('Trận sắp bắt đầu', $next['items'] ? s257_by_day($next['items']) : '', s257_url('fixtures')) . s257_section('Video mới từ kênh chính chủ', $clips['items'] ? s257_video_grid($clips) : '', s257_url('highlights') ?: s257_url('video')) . '<p class="s257-pointer">Trang tường thuật bằng dữ liệu và không phát sóng trận đấu. Video nằm trên kênh YouTube của đơn vị giữ bản quyền.</p>', 'ttl' => 30);
}

function s257_clip_list(string $match, int $max, string $not = ''): array
{
    $found = array();
    foreach (array('live', 'news', 'playlists') as $kind) {
        $list = s257_videos($kind, 600, $match);
        foreach ($list['items'] as $v) {
            if ($not === '' || !preg_match('~' . $not . '~iu', $v['title'])) {
                $found[$v['id']] = $v;
            }
        }
    }
    usort($found, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    return array('state' => $found ? 'ok' : $list['state'], 'items' => array_slice($found, 0, $max)) + $list;
}

function s257_clip_title(string $title): string
{
    $head = trim((string) preg_split('/\s*[|｜]\s*/u', $title)[0]);
    return mb_strlen($head) > 12 ? $head : $title;
}
