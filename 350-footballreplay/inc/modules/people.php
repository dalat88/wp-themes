<?php
defined('ABSPATH') || exit;

function s250_best_day(int $max = 12, int $matches = 8): array
{
    foreach (array(0, -1, -2) as $shift) {
        $list = s250_fb_day(s250_day($shift));
        $items = s250_event_pick($list['items'], 'ft');
        $top = array_flip(S250_SITE['top_leagues']);
        usort($items, fn ($a, $b) => array(isset($top[$a['league']['id']]) ? 0 : 1, -$a['hot']) <=> array(isset($top[$b['league']['id']]) ? 0 : 1, -$b['hot']));
        $items = array_slice($items, 0, $matches);
        S250_Feed::many(array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', $items));
        $out = array();
        foreach ($items as $e) {
            $m = s250_fb_match((int) $e['league']['id'], (int) $e['id']);
            S250_Feed::drop('football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json');
            foreach ($m['event'] ? $m['players'] : array() as $p) {
                if ((float) $p['rating'] > 0 && (int) $p['mins'] > 20) {
                    $out[] = array('event' => $e, 'team' => $e[$p['side']]) + $p;
                }
            }
        }
        if ($out) {
            usort($out, fn ($a, $b) => (float) $b['rating'] <=> (float) $a['rating']);
            return s250_list(array_slice($out, 0, $max), $list) + array('day' => s250_day($shift));
        }
    }
    return s250_list(array(), $list) + array('day' => s250_day());
}

function s250_best_table(array $list): string
{
    $rows = array();
    foreach ($list['items'] as $p) {
        $face = $p['photo'] !== '' ? '<img class="s250-face" src="' . esc_url($p['photo']) . '" alt="" width="32" height="32" loading="lazy" decoding="async">' : '';
        $rows[] = array('<span class="s250-sportsman">' . $face . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($p['team']['name']) . '</small></span></span>', '<b>' . esc_html(s250_number($p['rating'], 1)) . '</b>', (int) $p['goals'] . '/' . (int) $p['assists'], (int) $p['shots_on'] . '/' . (int) $p['shots'], (string) (int) $p['mins'], esc_html(s250_event_score($p['event'])));
    }
    return $rows ? s250_table(array('Cầu thủ', 'Điểm', 'Bàn/kiến tạo', 'Trúng đích/sút', 'Phút', 'Tỷ số'), $rows) : '';
}

function s250_view_best(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s250_best_day(30);
    return array('html' => s250_stamp($list) . ($list['items'] ? '<h2 class="s250-view-name">' . esc_html(s250_day_label($list['day'])) . '</h2>' . s250_best_table($list) . '<p class="s250-guideline">Điểm do nguồn chấm cho từng trận, thang mười. Chỉ tính cầu thủ đá hơn 20 phút ở các trận lớn trong ngày.</p>' : s250_state($list, 'Các trận vừa qua chưa có điểm cầu thủ.')), 'index' => (bool) $list['items'], 'ttl' => 900);
}
