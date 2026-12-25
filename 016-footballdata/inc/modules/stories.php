<?php
defined('ABSPATH') || exit;

function s290_stories(string $day, int $max = 12, array $leagues = array()): array
{
    S290_Feed::many(array(s290_fb_path('fixtures', $day), s290_fb_path('odds', $day)));
    $list = s290_fb_day($day);
    $prices = (array) (S290_Feed::get(s290_fb_path('odds', $day))['data']['odds'] ?? array());
    $top = array_flip(S290_SITE['top_leagues']);
    $cups = array_flip(array(1, 2, 3, 4, 5, 6, 7, 9, 15, 24, 45, 48, 81, 137, 143, 66, 341, 848));
    $out = array();
    foreach ($list['items'] as $e) {
        if ($leagues && !in_array((int) $e['league']['id'], $leagues, true)) {
            continue;
        }
        if ($e['state'] !== 'ft' || $e['given'] || $e['home']['score'] === '') {
            continue;
        }
        $a = (int) $e['home']['score'];
        $b = (int) $e['away']['score'];
        $won = $a === $b ? '' : ($a > $b ? 'home' : 'away');
        $lost = $won === 'home' ? 'away' : 'home';
        $score = max($a, $b) . '-' . min($a, $b);
        $half = array_map('intval', $e['half']);
        $mw = $prices[$e['id']]['now']['mw'] ?? array();
        $chance = $mw ? s290_od_chance($mw) : array();
        $rank = (isset($top[$e['league']['id']]) ? 40 : (isset($cups[$e['league']['id']]) ? 30 : 0)) + min(30, $e['hot'] / 3);
        $round = $e['round'] === 'Vòng' ? '' : $e['round'];
        $where = $e['league']['name'] . ($round !== '' ? ', ' . s290_small_first($round) : '');
        if ($won !== '' && $half[$won === 'home' ? 0 : 1] < $half[$won === 'home' ? 1 : 0]) {
            $out[] = array('kind' => 'Ngược dòng', 'rank' => $rank + 34, 'title' => $e[$won]['name'] . ' ngược dòng thắng ' . $e[$lost]['name'] . ' ' . $score, 'text' => 'Hết hiệp một ' . $e[$won]['name'] . ' còn bị dẫn ' . max($half) . '-' . min($half) . '. ' . $where . '.', 'event' => $e);
        } elseif ($won !== '' && $chance && $chance[$won === 'home' ? 0 : 2] < 24) {
            $out[] = array('kind' => 'Bất ngờ', 'rank' => $rank + 30, 'title' => $e[$won]['name'] . ' gây bất ngờ trước ' . $e[$lost]['name'] . ', tỷ số ' . $score, 'text' => 'Trước trận, cửa thắng của ' . $e[$won]['name'] . ' chỉ khoảng ' . round($chance[$won === 'home' ? 0 : 2]) . '%. ' . $where . '.', 'event' => $e);
        } elseif (abs($a - $b) >= 4) {
            $out[] = array('kind' => 'Thắng đậm', 'rank' => $rank + 22 + abs($a - $b), 'title' => $e[$won]['name'] . ' thắng ' . $e[$lost]['name'] . ' ' . $score, 'text' => 'Cách biệt ' . abs($a - $b) . ' bàn ' . ($won === 'home' ? 'trên sân nhà' : 'trên sân khách') . '. ' . $where . '.', 'event' => $e);
        } elseif ($a + $b >= 6) {
            $out[] = array('kind' => 'Mưa bàn thắng', 'rank' => $rank + 20 + $a + $b, 'title' => $e['home']['name'] . ' và ' . $e['away']['name'] . ' tạo ra ' . ($a + $b) . ' bàn thắng', 'text' => 'Trận đấu khép lại với tỷ số ' . $a . '-' . $b . '. ' . $where . '.', 'event' => $e);
        } elseif (isset($top[$e['league']['id']])) {
            $out[] = $won === ''
                ? array('kind' => 'Chia điểm', 'rank' => $rank, 'title' => $e['home']['name'] . ' hoà ' . $e['away']['name'] . ' ' . $a . '-' . $b, 'text' => ($a ? 'Hiệp một có tỷ số ' . implode('-', $half) . '. ' : 'Hai đội không ghi được bàn nào. ') . $where . '.', 'event' => $e)
                : array('kind' => 'Kết quả', 'rank' => $rank + 4, 'title' => $e[$won]['name'] . ' thắng ' . $e[$lost]['name'] . ' ' . $score, 'text' => ($won === 'home' ? 'Chủ nhà thắng trên sân của mình. ' : 'Đội khách thắng ngay trên sân của đối thủ. ') . $where . '.', 'event' => $e);
        }
    }
    usort($out, fn ($x, $y) => array(-$x['rank'], $x['event']['id']) <=> array(-$y['rank'], $y['event']['id']));
    return s290_list(array_slice($out, 0, $max), $list) + array('day' => $day);
}

function s290_stories_fresh(int $max = 12, array $leagues = array()): array
{
    $first = s290_stories(s290_day(), $max, $leagues);
    for ($i = -1; $i >= -4 && count($first['items']) < $max; $i--) {
        $more = s290_stories(s290_day($i), $max - count($first['items']), $leagues);
        $first = array('items' => array_merge($first['items'], $more['items']), 'state' => $more['items'] ? 'ok' : $first['state'], 'at' => max($first['at'], $more['at'])) + $first;
    }
    return $first;
}

function s290_story(array $s, string $class = ''): string
{
    $e = $s['event'];
    $title = $e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . esc_html($s['title']) . '</a>' : esc_html($s['title']);
    return '<article class="s290-chronicle' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><p class="s290-chronicle-kind"><span>' . esc_html($s['kind']) . '</span><time datetime="' . esc_attr(s290_time('c', $e['ts'])) . '">' . s290_time('H:i d/m', $e['ts']) . '</time></p><h3 class="s290-chronicle-title">' . $title . '</h3><p class="s290-chronicle-text">' . esc_html($s['text']) . '</p><p class="s290-chronicle-teams">' . s290_logo($e['home'], 28) . '<b>' . esc_html(s290_event_score($e)) . '</b>' . s290_logo($e['away'], 28) . '</p></article>';
}
