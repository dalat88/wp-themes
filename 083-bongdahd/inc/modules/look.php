<?php
defined('ABSPATH') || exit;

add_action('wp_head', static function (): void {
    if (is_front_page()) {
        echo '<link rel="preconnect" href="https://i.ytimg.com">';
    }
}, 2);

function s248_big_first(array $a, array $b): int
{
    $top = array_flip(S248_SITE['top_leagues']);
    $rank = fn ($e) => array(isset($top[$e['league']['id']]) ? 0 : (preg_match('/ nữ| U\d\d/u', $e['home']['name']) ? 2 : 1), -$e['hot'], $e['ts']);
    return $rank($a) <=> $rank($b);
}

function s248_focus_grid(array $day): string
{
    $live = s248_event_pick($day['items'], 'live');
    $next = s248_event_pick($day['items'], 'ns');
    $done = s248_event_pick($day['items'], 'ft');
    foreach (array(&$live, &$next, &$done) as &$set) {
        usort($set, 's248_big_first');
    }
    unset($set);
    $live = array_slice($live, 0, 4);
    $next = array_slice($next, 0, max(4, 8 - count($live)));
    $list = array_merge($live, $next, $done);
    if (!$list) {
        return s248_state($day, 'Hôm nay chưa có trận nào trong khung ngắm.');
    }
    return s248_live('focus', '<p class="s248-legend"><span class="s248-legend-live">đang đá</span><span class="s248-legend-done">đã xong</span><span class="s248-legend-wait">chưa đá</span></p><div class="s248-assembly-list">' . implode('', array_map('s248_ui_event', array_slice($list, 0, 12))) . '</div>', true, s248_day());
}

function s248_clip_name(array $v): string
{
    $first = trim((string) preg_split('/[|｜]/u', (string) preg_replace('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u', '', $v['title']))[0]);
    $name = (string) preg_replace('/^(?:highlights?|trực tiếp)\b[\s:]*/iu', '', $first);
    if (str_contains($name, ' - ') && mb_strtoupper($name) === $name) {
        $name = strtr(mb_convert_case($name, MB_CASE_TITLE), array('Fc' => 'FC', 'Shb' => 'SHB', 'Cahn' => 'CAHN', ' - ' => ' – '));
    }
    return $name !== '' ? $name : $v['title'];
}

function s248_video_card(array $v, string $class = '', string $load = 'lazy'): string
{
    $name = s248_clip_name($v);
    $image = $load === 'eager' ? str_replace('mqdefault', 'hqdefault', $v['image']) : $v['image'];
    $thumb = '<img src="' . esc_url($image) . '" alt="" width="320" height="180" fetchpriority="' . ($load === 'eager' ? 'high' : 'low') . '" loading="' . $load . '" decoding="async">';
    if (is_front_page() && $load === 'lazy') {
        $thumb = '<template data-after-cover>' . $thumb . '</template><noscript>' . $thumb . '</noscript>';
    }
    return '<article class="s248-video' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><button type="button" class="s248-video-open" data-video="' . esc_attr($v['id']) . '" data-title="' . esc_attr($v['title']) . '" aria-label="' . esc_attr('Mở clip ' . $name) . '">' . $thumb . '<span class="s248-video-play">' . s248_icon('play', 20) . '</span><span class="s248-video-time">' . esc_html($v['length']) . '</span></button><div class="s248-video-foot"><h3 class="s248-video-title">' . esc_html($name) . '</h3><time class="s248-video-day" datetime="' . esc_attr(s248_time('c', $v['ts'])) . '">' . esc_html(s248_time('d/m/Y', $v['ts'])) . '</time></div></article>';
}

function s248_ui_event(array $e): string
{
    $row = fn (array $t) => '<span class="s248-aim-team' . ($t['win'] ? ' s248-aim-won' : '') . '">' . s248_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span><b>' . esc_html((string) $t['score']) . '</b></span>';
    return s248_event_open($e, 's248-aim') . '<span class="s248-aim-top"><b>' . esc_html($e['state'] === 'ns' ? s248_time('H:i', $e['ts']) : $e['label']) . '</b><span>' . s248_time('d/m', $e['ts']) . '</span></span>' . $row($e['home']) . $row($e['away']) . '<small>' . esc_html($e['league']['name']) . '</small>' . s248_event_close($e);
}

function s248_ui_post(array $p): string
{
    return '<article class="s248-canvas-note"><time datetime="' . esc_attr(s248_time('c', $p['ts'])) . '">' . esc_html(s248_time('d/m/Y', $p['ts'])) . '</time><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p></article>';
}

function s248_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s248-canvas-head"><h1 class="s248-canvas-title">' . esc_html($title) . '</h1><div class="s248-canvas-side">' . ($lead !== '' ? '<p class="s248-canvas-lead">' . esc_html($lead) . '</p>' : '') . s248_crumbs() . $side . '</div></header>';
}

function s248_group_head(array $group): string
{
    $l = $group['league'];
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    return '<header class="s248-assembly-head">' . s248_league_mark($l) . '<h3 class="s248-assembly-name">' . $name . '</h3><span class="s248-ruler" aria-hidden="true"></span><span class="s248-assembly-count">' . count($group['items']) . ' trận</span></header>';
}

function s248_match_head(array $m): string
{
    $e = $m['event'];
    $team = fn (array $t) => '<div class="s248-subject">' . s248_logo($t, 96) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    return '<div class="s248-scene s248-is-' . esc_attr($e['state']) . '"><p>' . esc_html(trim($e['league']['name'] . ', ' . $e['round'], ', ')) . '</p><p>' . esc_html(s248_time('H:i d/m/Y', $e['ts'])) . '</p>' . $team($e['home']) . '<div class="s248-lock"><strong>' . esc_html($e['state'] === 'ns' ? s248_time('H:i', $e['ts']) : s248_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? 'Chưa đá' : $e['label']) . '</span></div>' . $team($e['away']) . '<p>' . esc_html($e['venue'] !== '' ? $e['venue'] : 'Chưa rõ sân') . '</p><p>' . esc_html($m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : $e['note']) . '</p></div>';
}
