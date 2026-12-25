<?php
defined('ABSPATH') || exit;

function s239_centre_card(array $m): string
{
    $e = $m['event'];
    $last = array_slice(array_reverse($m['events']), 0, 5);
    $play = s239_match_events(array('events' => $last) + $m);
    $keys = array_intersect_key($m['stats'], array('Ball Possession' => 1, 'Total Shots' => 1, 'Shots on Goal' => 1, 'Corner Kicks' => 1));
    return '<article class="s239-centre"' . s239_event_attrs($e) . '>' . s239_match_head($m) . '<div class="s239-centre-body">' . ($play !== '' ? $play : '<p class="s239-clue">Nguồn chưa gửi diễn biến của trận này.</p>') . ($keys ? '<div>' . s239_match_stats(array('stats' => $keys)) . '</div>' : '') . '</div>' . ($e['url'] !== '' ? '<a class="s239-section-link" href="' . esc_url($e['url']) . '">Theo dõi trận này' . s239_icon('go', 16) . '</a>' : '') . '</article>';
}

function s239_centre(int $max = 4): array
{
    $live = s239_fb_live();
    $top = array_flip(S239_SITE['top_leagues']);
    $items = $live['items'];
    usort($items, fn ($a, $b) => array($top[$a['league']['id']] ?? 99, -$a['hot']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot']));
    $items = array_slice($items, 0, $max);
    S239_Feed::many(array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', $items));
    $out = array();
    foreach ($items as $e) {
        $m = s239_fb_match((int) $e['league']['id'], (int) $e['id']);
        S239_Feed::drop('football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json');
        if ($m['event']) {
            $m['event'] = $m['event']['state'] === 'live' ? $m['event'] : $e;
            $out[] = $m;
        }
    }
    return s239_list($out, $live) + array('all' => $live['items']);
}

function s239_view_centre(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s239_centre(4);
    $next = s239_fb_hot(16);
    $next['items'] = s239_event_pick($next['items'], 'ns');
    $html = $list['items'] ? '<div class="s239-centres">' . implode('', array_map('s239_centre_card', $list['items'])) . '</div>' . (count($list['all']) > count($list['items']) ? s239_section('Tất cả trận đang đá', s239_groups($list['all'])) : '') : s239_state($list, 'Lúc này không có trận nào đang đá. Trang tự làm mới khi bóng lăn.');
    $clips = s239_videos('live', 6);
    return array('html' => s239_live('centre', s239_stamp($list) . $html) . s239_section('Trận sắp bắt đầu', $next['items'] ? s239_by_day($next['items']) : '', s239_url('fixtures')) . s239_section('Video mới từ kênh chính chủ', $clips['items'] ? s239_video_grid($clips) : '', s239_url('highlights') ?: s239_url('video')) . '<p class="s239-clue">Trang tường thuật bằng dữ liệu và không phát sóng trận đấu. Video nằm trên kênh YouTube của đơn vị giữ bản quyền.</p>', 'ttl' => 30);
}

function s239_clip_list(string $match, int $max, string $not = ''): array
{
    $found = array();
    foreach (array('live', 'news', 'playlists') as $kind) {
        $list = s239_videos($kind, 600, $match);
        foreach ($list['items'] as $v) {
            if ($not === '' || !preg_match('~' . $not . '~iu', $v['title'])) {
                $found[$v['id']] = $v;
            }
        }
    }
    usort($found, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    return array('state' => $found ? 'ok' : $list['state'], 'items' => array_slice($found, 0, $max)) + $list;
}

function s239_clips_named(string $words, int $max): array
{
    $found = array();
    foreach (array('live', 'news', 'playlists') as $kind) {
        $list = s239_videos($kind, 600);
        foreach ($list['items'] as $v) {
            if (preg_match("~\b(?:$words)\b~", mb_strtolower(remove_accents($v['title'])))) {
                $found[$v['id']] = $v;
            }
        }
    }
    usort($found, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    return array('state' => $found ? 'ok' : $list['state'], 'items' => array_slice($found, 0, $max)) + $list;
}

function s239_view_highlights(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $sets = (array) ($args['sets'] ?? array('Highlight mới nhất' => 'highlights?', 'Bàn thắng và pha bóng' => 'bàn thắng|siêu phẩm|ghi bàn|goals?\b|lập công|focus cam'));
    $html = '';
    $seen = array();
    $home = s239_home_league();
    if ($home) {
        $words = array();
        foreach (s239_fb_table($home)['items'] as $group) {
            $words = array_merge($words, array_map(fn ($row) => s239_clip_word($row['team']), $group['rows']));
        }
        $words = implode('|', array_unique(array_filter($words)));
        $list = $words !== '' ? s239_clips_named($words, 24) : array('items' => array());
        $seen = array_fill_keys(array_column($list['items'], 'id'), true);
        $html = $list['items'] ? s239_section('Video có các đội của giải', s239_video_grid($list)) : s239_gap('Chưa có video của giải này', 'Các kênh chính chủ trong nguồn chưa đăng clip nào nhắc tới các đội của giải. Dưới đây là clip của những giải khác.');
    }
    foreach ($sets as $name => $match) {
        $list = s239_clip_list((string) $match, 60);
        $list['items'] = array_slice(array_values(array_filter($list['items'], fn ($v) => !isset($seen[$v['id']]))), 0, 24);
        $seen += array_fill_keys(array_column($list['items'], 'id'), true);
        $html .= $list['items'] ? s239_section($home ? 'Giải khác: ' . s239_small_first((string) $name) : (string) $name, s239_video_grid($list)) : '';
    }
    return array('html' => ($html !== '' ? $html : s239_video_grid(s239_videos('live', 12))) . '<p class="s239-clue">Video phát từ kênh YouTube của chủ sở hữu. Trang chỉ nhúng trình phát và không lưu bản sao.</p>', 'ttl' => 900);
}
