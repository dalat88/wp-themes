<?php
defined('ABSPATH') || exit;

function s219_centre_card(array $m): string
{
    $e = $m['event'];
    $last = array_slice(array_reverse($m['events']), 0, 5);
    $play = s219_match_events(array('events' => $last) + $m);
    $keys = array_intersect_key($m['stats'], array('Ball Possession' => 1, 'Total Shots' => 1, 'Shots on Goal' => 1, 'Corner Kicks' => 1));
    return '<article class="s219-centre"' . s219_event_attrs($e) . '>' . s219_match_head($m) . '<div class="s219-centre-body">' . ($play !== '' ? $play : '<p class="s219-guideline">Nguồn chưa gửi diễn biến của trận này.</p>') . ($keys ? '<div>' . s219_match_stats(array('stats' => $keys)) . '</div>' : '') . '</div>' . ($e['url'] !== '' ? '<a class="s219-section-link" href="' . esc_url($e['url']) . '">Theo dõi trận này' . s219_icon('go', 16) . '</a>' : '') . '</article>';
}

function s219_centre(int $max = 4): array
{
    $live = s219_fb_live();
    $top = array_flip(S219_SITE['top_leagues']);
    $items = $live['items'];
    usort($items, fn ($a, $b) => array($top[$a['league']['id']] ?? 99, -$a['hot']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot']));
    $items = array_slice($items, 0, $max);
    S219_Feed::many(array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', $items));
    $out = array();
    foreach ($items as $e) {
        $m = s219_fb_match((int) $e['league']['id'], (int) $e['id']);
        S219_Feed::drop('football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json');
        if ($m['event']) {
            $m['event'] = $m['event']['state'] === 'live' ? $m['event'] : $e;
            $out[] = $m;
        }
    }
    return s219_list($out, $live) + array('all' => $live['items']);
}

function s219_view_centre(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s219_centre(4);
    $next = s219_fb_hot(16);
    $next['items'] = s219_event_pick($next['items'], 'ns');
    $html = $list['items'] ? '<div class="s219-centres">' . implode('', array_map('s219_centre_card', $list['items'])) . '</div>' . (count($list['all']) > count($list['items']) ? s219_section('Tất cả trận đang đá', s219_groups($list['all'])) : '') : s219_state($list, 'Lúc này không có trận nào đang đá. Trang tự làm mới khi bóng lăn.');
    $clips = s219_videos('live', 6);
    return array('html' => s219_live('centre', s219_stamp($list) . $html) . s219_section('Trận sắp bắt đầu', $next['items'] ? s219_by_day($next['items']) : '', s219_url('fixtures')) . s219_section('Video mới từ kênh chính chủ', $clips['items'] ? s219_video_grid($clips) : '', s219_url('highlights') ?: s219_url('video')) . '<p class="s219-guideline">Trang tường thuật bằng dữ liệu và không phát sóng trận đấu. Video nằm trên kênh YouTube của đơn vị giữ bản quyền.</p>', 'ttl' => 30);
}

function s219_clip_list(string $match, int $max, string $not = ''): array
{
    $found = array();
    foreach (array('live', 'news', 'playlists') as $kind) {
        $list = s219_videos($kind, 600, $match);
        foreach ($list['items'] as $v) {
            if ($not === '' || !preg_match('~' . $not . '~iu', $v['title'])) {
                $found[$v['id']] = $v;
            }
        }
    }
    usort($found, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    return array('state' => $found ? 'ok' : $list['state'], 'items' => array_slice($found, 0, $max)) + $list;
}

function s219_clips_named(string $words, int $max): array
{
    $found = array();
    foreach (array('live', 'news', 'playlists') as $kind) {
        $list = s219_videos($kind, 600);
        foreach ($list['items'] as $v) {
            if (preg_match("~\b(?:$words)\b~", mb_strtolower(remove_accents($v['title'])))) {
                $found[$v['id']] = $v;
            }
        }
    }
    usort($found, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    return array('state' => $found ? 'ok' : $list['state'], 'items' => array_slice($found, 0, $max)) + $list;
}

function s219_view_highlights(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $sets = (array) ($args['sets'] ?? array('Highlight mới nhất' => 'highlights?', 'Bàn thắng và pha bóng' => 'bàn thắng|siêu phẩm|ghi bàn|goals?\b|lập công|focus cam'));
    $html = '';
    $seen = array();
    $home = s219_home_league();
    if ($home) {
        $words = array();
        foreach (s219_fb_table($home)['items'] as $group) {
            $words = array_merge($words, array_map(fn ($row) => s219_clip_word($row['team']), $group['rows']));
        }
        $words = implode('|', array_unique(array_filter($words)));
        $list = $words !== '' ? s219_clips_named($words, 24) : array('items' => array());
        $seen = array_fill_keys(array_column($list['items'], 'id'), true);
        $html = $list['items'] ? s219_section('Video có các đội của giải', s219_video_grid($list)) : s219_gap('Chưa có video của giải này', 'Các kênh chính chủ trong nguồn chưa đăng clip nào nhắc tới các đội của giải. Dưới đây là clip của những giải khác.');
    }
    foreach ($sets as $name => $match) {
        $list = s219_clip_list((string) $match, 60);
        $list['items'] = array_slice(array_values(array_filter($list['items'], fn ($v) => !isset($seen[$v['id']]))), 0, 24);
        $seen += array_fill_keys(array_column($list['items'], 'id'), true);
        $html .= $list['items'] ? s219_section($home ? 'Giải khác: ' . s219_small_first((string) $name) : (string) $name, s219_video_grid($list)) : '';
    }
    return array('html' => ($html !== '' ? $html : s219_video_grid(s219_videos('live', 12))) . '<p class="s219-guideline">Video phát từ kênh YouTube của chủ sở hữu. Trang chỉ nhúng trình phát và không lưu bản sao.</p>', 'ttl' => 900);
}
