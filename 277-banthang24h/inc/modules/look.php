<?php
defined('ABSPATH') || exit;

const S246_BALL = '<svg viewBox="0 0 20 20" width="14" height="14" aria-hidden="true"><circle cx="10" cy="10" r="9" fill="#ffffff" stroke="currentColor" stroke-width="2"/><path d="M10 6l4 3-1.500 4.500h-5L6 9z" fill="currentColor"/></svg>';

function s246_goal_clips(int $max): array
{
    $out = array();
    foreach (array('bàn thắng|siêu phẩm|ghi bàn|lập công|xé lưới|dứt điểm', 'highlights?') as $match) {
        foreach (s246_clip_list($match, 30, 'MMA|futsal|bản tin|thế giới ngoại hạng')['items'] as $v) {
            $out[$v['id']] ??= $v;
        }
    }
    $out = array_values(array_filter($out, fn ($v) => $v['ts'] > time() - 200 * DAY_IN_SECONDS)) ?: array_values($out);
    return array_slice($out, 0, $max);
}

function s246_goal_days(): array
{
    $top = array_flip(S246_SITE['top_leagues']);
    $sum = fn ($e) => (int) $e['home']['score'] + (int) $e['away']['score'];
    foreach (array(0, -1) as $shift) {
        $items = s246_event_pick(s246_fb_day(s246_day($shift))['items'], 'ft');
        if (count($items) < 4) {
            continue;
        }
        $rich = $items;
        $rank = fn ($e) => array(isset($top[$e['league']['id']]) ? 0 : (preg_match('/ nữ| U\d\d/u', $e['home']['name']) ? 2 : 1), -$e['hot']);
        usort($items, fn ($a, $b) => $rank($a) <=> $rank($b));
        usort($rich, fn ($a, $b) => array($sum($b), $b['hot']) <=> array($sum($a), $a['hot']));
        $goals = array_values(array_filter($items, $sum));
        return array('day' => s246_day($shift), 'items' => array_merge($goals, array_values(array_udiff($items, $goals, fn ($a, $b) => $a['id'] <=> $b['id']))), 'rich' => array_slice($rich, 0, 8));
    }
    return array('day' => s246_day(), 'items' => array(), 'rich' => array());
}

function s246_clip_name(array $v): string
{
    $first = trim((string) preg_split('/[|｜]/u', (string) preg_replace('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u', '', $v['title']))[0]);
    $name = (string) preg_replace('/^(?:highlights?|trực tiếp)\b[\s:]*/iu', '', $first);
    if (mb_strtoupper($name) === $name) {
        $name = str_contains($name, ' - ') ? mb_convert_case($name, MB_CASE_TITLE) : $name;
        $name = strtr($name, array('Fc' => 'FC', 'Shb' => 'SHB', 'Cahn' => 'CAHN', ' - ' => ' – '));
    }
    return $name !== '' ? $name : $v['title'];
}

function s246_ball(array $v): string
{
    $name = s246_clip_name($v);
    return '<li><a class="s246-knot" href="https://www.youtube.com/watch?v=' . esc_attr($v['id']) . '" rel="noopener" data-ball="' . esc_attr($v['id']) . '" data-title="' . esc_attr($name) . '"><span class="s246-knot-skin"><img src="' . esc_url($v['image']) . '" alt="" width="320" height="180" decoding="async"></span><span class="s246-knot-name">' . esc_html($name) . '</span><small>' . s246_time('d/m', $v['ts']) . ' · ' . esc_html($v['length']) . '</small></a></li>';
}

function s246_video_card(array $v, string $class = '', string $load = 'lazy'): string
{
    $name = s246_clip_name($v);
    return '<article class="s246-video' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><button type="button" class="s246-video-open" data-video="' . esc_attr($v['id']) . '" data-title="' . esc_attr($v['title']) . '" aria-label="' . esc_attr('Phát clip ' . $name) . '"><img src="' . esc_url($load === 'eager' ? str_replace('mqdefault', 'hqdefault', $v['image']) : $v['image']) . '" alt="" width="320" height="180" loading="' . $load . '" decoding="async"><span class="s246-video-play">' . s246_icon('play', 22) . '</span></button><h3 class="s246-video-title">' . esc_html($name) . '</h3><p class="s246-video-day"><time datetime="' . esc_attr(s246_time('c', $v['ts'])) . '">' . esc_html(s246_time('d/m/Y', $v['ts'])) . '</time> · dài ' . esc_html($v['length']) . '</p></article>';
}

function s246_goal_line(array $e): string
{
    $m = s246_fb_match((int) $e['league']['id'], (int) $e['id']);
    $goals = array_values(array_filter($m['event'] ? $m['events'] : array(), fn ($g) => in_array($g['kind'], array('goal', 'own'), true)));
    if (!$goals) {
        return '';
    }
    $dots = $rows = '';
    $used = array();
    foreach ($goals as $g) {
        $min = min(120, (int) $g['min']);
        $end = max(90, ...array_map(fn ($x) => min(120, (int) $x['min']), $goals));
        $x = 20 + round(560 * $min / $end);
        while (isset($used[$g['side']][$x]) || isset($used[$g['side']][$x - 8]) || isset($used[$g['side']][$x + 8])) {
            $x += 4;
        }
        $used[$g['side']][$x] = true;
        $y = $g['side'] === 'home' ? 26 : 62;
        $dots .= '<line x1="' . $x . '" y1="44" x2="' . $x . '" y2="' . $y . '"/><circle class="s246-spot-' . $g['side'] . '" cx="' . $x . '" cy="' . $y . '" r="10"/>';
        $rows .= '<li class="s246-by-' . $g['side'] . '"><b>' . esc_html($g['min']) . '</b><span>' . esc_html($g['player']) . ($g['kind'] === 'own' ? ' <small>phản lưới</small>' : '') . '</span></li>';
    }
    $name = esc_html($e['home']['name'] . ' ') . '<b>' . esc_html(s246_event_score($e)) . '</b>' . esc_html(' ' . $e['away']['name']);
    return '<article class="s246-mins"><p>' . esc_html($e['league']['name']) . '</p><h3>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $name . '</a>' : $name) . '</h3><svg viewBox="0 0 600 88" role="img" aria-label="Các bàn thắng xếp theo phút"><path d="M20 44h560M20 36v16M300 36v16M580 36v16"/>' . $dots . '</svg><ul>' . $rows . '</ul></article>';
}

function s246_ui_event(array $e): string
{
    $side = function (array $t, string $key) use ($e): string {
        $n = min(7, (int) $t['score']);
        return '<span class="s246-shot s246-shot-' . $key . ($t['win'] ? ' s246-shot-won' : '') . '"><span>' . esc_html($t['name']) . '</span><i>' . ($e['state'] === 'ns' ? '' : str_repeat(S246_BALL, $n)) . '</i></span>';
    };
    return s246_event_open($e, 's246-shots') . $side($e['home'], 'home') . '<span class="s246-shot-mid"><b>' . esc_html($e['state'] === 'ns' ? s246_time('H:i', $e['ts']) : s246_event_score($e)) . '</b><small>' . esc_html($e['state'] === 'ns' ? s246_time('d/m', $e['ts']) : $e['label']) . '</small></span>' . $side($e['away'], 'away') . s246_event_close($e);
}

function s246_ui_post(array $p): string
{
    return '<article class="s246-beside"><time datetime="' . esc_attr(s246_time('c', $p['ts'])) . '">' . esc_html(s246_time('d/m', $p['ts'])) . '</time><div><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p></div></article>';
}

function s246_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s246-leaf-head"><div class="s246-leaf-net"><h1 class="s246-leaf-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s246-leaf-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div>' . s246_crumbs() . '</header>';
}

function s246_group_head(array $group): string
{
    $l = $group['league'];
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    $goals = array_sum(array_map(fn ($e) => (int) $e['home']['score'] + (int) $e['away']['score'], $group['items']));
    return '<header class="s246-assembly-head">' . s246_league_mark($l) . '<h3 class="s246-assembly-name">' . $name . '</h3><span class="s246-assembly-count">' . count($group['items']) . ' trận' . ($goals ? ', ' . $goals . ' bàn' : '') . '</span></header>';
}

function s246_match_head(array $m): string
{
    $e = $m['event'];
    $team = fn (array $t) => '<div class="s246-kick">' . s246_logo($t, 88) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : '', $e['note']));
    return '<div class="s246-frame s246-is-' . esc_attr($e['state']) . '">' . $team($e['home']) . '<div class="s246-frame-net"><strong>' . esc_html($e['state'] === 'ns' ? s246_time('H:i', $e['ts']) : s246_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s246_time('d/m/Y', $e['ts']) : $e['label']) . '</span></div>' . $team($e['away']) . '<p>' . esc_html(implode(' · ', array_merge(array($e['league']['name'], s246_time('H:i d/m/Y', $e['ts'])), $meta))) . '</p></div>';
}
