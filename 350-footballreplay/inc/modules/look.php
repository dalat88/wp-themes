<?php
defined('ABSPATH') || exit;

const S250_REWIND = '<svg class="s250-rew" viewBox="0 0 120 80" aria-hidden="true"><path d="M58 6v68L4 40zM116 6v68L62 40z"/></svg>';

function s250_big_first(array $a, array $b): int
{
    $top = array_flip(S250_SITE['top_leagues']);
    $goals = fn ($e) => (int) $e['home']['score'] + (int) $e['away']['score'];
    $rank = fn ($e) => array(isset($top[$e['league']['id']]) ? 0 : (preg_match('/ nữ| U\d\d/u', $e['home']['name']) ? 2 : 1), -$e['hot'], -$goals($e));
    return $rank($a) <=> $rank($b);
}

function s250_back_days(): array
{
    S250_Feed::many(array_map(fn ($i) => s250_fb_path('fixtures', s250_day($i)), range(0, -5)));
    $clips = array();
    foreach (s250_clip_list('highlights?|bàn thắng|focus cam|siêu phẩm', 40, 'MMA|futsal|bản tin|thế giới ngoại hạng')['items'] as $v) {
        $clips[s250_time('Y-m-d', $v['ts'])][] = $v;
    }
    $out = array();
    foreach (range(0, -5) as $shift) {
        $day = s250_day($shift);
        $items = s250_event_pick(s250_fb_day($day)['items'], 'ft');
        $n = s250_fb_totals($items);
        usort($items, 's250_big_first');
        if ($items) {
            $mine = $clips[$day] ?? array();
            usort($mine, fn ($a, $b) => preg_match('/highlight/iu', $b['title']) <=> preg_match('/highlight/iu', $a['title']));
            $out[$day] = array('items' => $items, 'clips' => array_map(fn ($v, $i) => $i ? $v : array('image' => str_replace('mqdefault', 'hqdefault', $v['image'])) + $v, array_slice($mine, 0, 4), array_keys(array_slice($mine, 0, 4))), 'done' => (int) $n['done'], 'goals' => (int) $n['goals']);
        }
    }
    return $out;
}

function s250_back_day(string $day, array $set): string
{
    $rows = implode('', array_map('s250_ui_event', array_slice($set['items'], 0, $set['clips'] ? 5 : 6)));
    $clips = implode('', array_map('s250_video_card', $set['clips']));
    $more = s250_url('results', $day === s250_day() ? array() : array($day));
    return '<section class="s250-stop" id="ngay-' . esc_attr($day) . '" data-stop><header><h2>' . esc_html($day === s250_day() ? 'Hôm nay' : s250_weekday($day)) . ' <span>' . esc_html(s250_time('d/m', s250_day_ts($day))) . '</span></h2><p>' . $set['done'] . ' trận đã xong, ' . $set['goals'] . ' bàn</p></header><div class="s250-stop-body' . ($clips !== '' ? '' : ' s250-stop-plain') . '">' . ($clips !== '' ? '<div class="s250-stop-clips">' . $clips . '</div>' : '') . '<div class="s250-stop-rows">' . $rows . '</div></div>' . ($more !== '' ? '<a class="s250-stop-more" href="' . esc_url($more) . '">Mọi tỷ số ngày ' . esc_html(s250_time('d/m', s250_day_ts($day))) . s250_icon('go', 16) . '</a>' : '') . '</section>';
}

function s250_clip_name(array $v): string
{
    $first = trim((string) preg_split('/[|｜]/u', (string) preg_replace('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u', '', $v['title']))[0]);
    $name = (string) preg_replace('/^(?:highlights?|trực tiếp)\b[\s:]*/iu', '', $first);
    if (str_contains($name, ' - ') && mb_strtoupper($name) === $name) {
        $name = strtr(mb_convert_case($name, MB_CASE_TITLE), array('Fc' => 'FC', 'Shb' => 'SHB', 'Cahn' => 'CAHN', 'Mma' => 'MMA', ' - ' => ' – '));
    }
    return $name !== '' ? $name : $v['title'];
}

function s250_video_card(array $v, string $class = ''): string
{
    $name = s250_clip_name($v);
    return '<article class="s250-video' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><button type="button" class="s250-video-open" data-video="' . esc_attr($v['id']) . '" data-title="' . esc_attr($v['title']) . '" aria-label="' . esc_attr('Xem lại ' . $name) . '"><img src="' . esc_url($v['image']) . '" alt="" width="320" height="180" loading="lazy" decoding="async"><span class="s250-video-play">' . s250_icon('play', 20) . '</span></button><p class="s250-video-day"><time datetime="' . esc_attr(s250_time('c', $v['ts'])) . '">' . esc_html(s250_time('d/m/Y', $v['ts'])) . '</time><span>' . esc_html($v['length']) . '</span></p><h3 class="s250-video-title">' . esc_html($name) . '</h3></article>';
}

function s250_played(array $e): int
{
    return match ($e['state']) {
        'ft' => 100,
        'live' => preg_match('/\d+/', $e['label'], $m) ? (int) min(98, round(100 * $m[0] / 90)) : 50,
        default => 0,
    };
}

function s250_ui_event(array $e): string
{
    $at = s250_played($e);
    $name = fn (array $t) => '<span' . ($t['win'] ? ' class="s250-track-won"' : '') . '>' . esc_html($t['name']) . '</span>';
    return s250_event_open($e, 's250-track') . '<span class="s250-track-top">' . $name($e['home']) . '<b>' . esc_html($e['state'] === 'ns' ? s250_time('H:i', $e['ts']) : s250_event_score($e)) . '</b>' . $name($e['away']) . '</span><svg viewBox="0 0 100 4" preserveAspectRatio="none" aria-hidden="true"><rect class="s250-track-line" width="100" height="4"/><rect class="s250-track-fill" width="' . $at . '" height="4"/></svg><span class="s250-track-low"><span>' . esc_html($e['league']['name']) . '</span><span>' . esc_html(($e['state'] === 'ns' ? 'Chưa đá' : $e['label']) . ', ' . s250_time('d/m', $e['ts'])) . '</span></span>' . s250_event_close($e);
}

function s250_ui_post(array $p): string
{
    return '<article class="s250-recall"><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p><time datetime="' . esc_attr(s250_time('c', $p['ts'])) . '">' . esc_html(s250_time('d/m/Y', $p['ts'])) . '</time></article>';
}

function s250_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s250-sheetpage-head">' . S250_REWIND . '<div>' . s250_crumbs() . '<h1 class="s250-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s250-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s250_group_head(array $group): string
{
    $l = $group['league'];
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    return '<header class="s250-pool-head"><h3 class="s250-pool-name">' . $name . '</h3><p>' . s250_league_mark($l) . '<span>' . esc_html($l['country'] !== '' ? $l['country'] . ', ' : '') . '<span class="s250-pool-count">' . count($group['items']) . ' trận</span></span></p></header>';
}

function s250_match_head(array $m): string
{
    $e = $m['event'];
    $team = fn (array $t) => '<div class="s250-cast">' . s250_logo($t, 80) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $dots = '';
    $end = max(90, ...array_map(fn ($v) => min(120, (int) $v['min']), $m['events'] ?: array(array('min' => 0))));
    foreach ($m['events'] as $v) {
        if (in_array($v['kind'], array('goal', 'own', 'red'), true)) {
            $dots .= '<circle class="s250-at-' . esc_attr($v['kind']) . '" cx="' . round(10 + 980 * min(120, (int) $v['min']) / $end) . '" cy="' . ($v['side'] === 'home' ? 14 : 62) . '" r="13"><title>' . esc_html($v['min'] . ' ' . $v['text'] . ', ' . $v['player']) . '</title></circle>';
        }
    }
    $meta = array_filter(array($e['league']['name'], $e['round'], s250_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : '', $e['note']));
    return '<div class="s250-watchroom s250-is-' . esc_attr($e['state']) . '"><div class="s250-watchroom-row">' . $team($e['home']) . '<p><strong>' . esc_html($e['state'] === 'ns' ? s250_time('H:i', $e['ts']) : s250_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? 'Chưa đá' : $e['label']) . '</span></p>' . $team($e['away']) . '</div><svg viewBox="0 0 1000 76" role="img" aria-label="Bàn thắng và thẻ đỏ theo phút"><rect class="s250-track-line" x="10" y="34" width="980" height="8" rx="4"/><rect class="s250-track-fill" x="10" y="34" width="' . round(9.8 * s250_played($e)) . '" height="8" rx="4"/>' . $dots . '</svg><p>' . esc_html(implode(' · ', $meta)) . '</p></div>';
}
