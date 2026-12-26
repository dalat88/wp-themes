<?php
defined('ABSPATH') || exit;

function s187_stage_vi(array $e): string
{
    return trim(strtr($e['round'] !== '' ? $e['round'] : (string) ($e['stage'] ?? ''), array('Grand Chung kết' => 'Chung kết tổng', 'Upper Bracket' => 'Nhánh thắng', 'Lower Bracket' => 'Nhánh thua', 'kếts' => 'kết', 'Group Stage' => 'Vòng bảng', 'Swiss Stage' => 'Vòng Thuỵ Sĩ', 'Regular Season' => 'Vòng chính', 'Group ' => 'Bảng ', 'Playoffs' => 'Playoff', 'Elimination Trận' => 'Trận loại', 'Winners Trận' => 'Trận nhánh thắng', 'Decider Trận' => 'Trận quyết định', 'Opening Trận' => 'Trận mở màn')));
}

function s187_ram(array $team, string $class, bool $wait): string
{
    return '<span class="' . $class . ($team['win'] ? ' s187-ram-won' : ($wait ? '' : ' s187-ram-lost')) . '"><span>' . esc_html(trim($team['name'])) . '</span><b>' . esc_html((string) $team['score']) . '</b></span>';
}

function s187_ui_event(array $e): string
{
    $wait = $e['state'] !== 'ft';
    $say = $e['state'] === 'live' || $e['state'] === 'off' || $e['state'] === 'unk' ? $e['label'] : ($e['format'] ?? '');
    return s187_event_open($e, 's187-ram')
        . '<span class="s187-ram-when"><time datetime="' . esc_attr(s187_time('c', $e['ts'])) . '">' . esc_html(s187_time('H:i', $e['ts'])) . '</time><small>' . esc_html($say) . '</small></span>'
        . s187_ram($e['home'], 's187-ram-home', $wait) . s187_ram($e['away'], 's187-ram-away', $wait)
        . '<span class="s187-ram-note"><span class="s187-ram-cup">' . esc_html($e['league']['name']) . '</span> <span>' . esc_html(s187_stage_vi($e)) . '</span></span>'
        . s187_event_close($e);
}

function s187_ui_post(array $p): string
{
    return '<article class="s187-shout"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><p><span>' . esc_html($p['cat']) . '</span><time datetime="' . esc_attr(s187_time('c', $p['ts'])) . '">' . esc_html(s187_time('d/m', $p['ts'])) . '</time></p></a></article>';
}

function s187_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s187-sheetpage-head">' . s187_crumbs() . '<h1 class="s187-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s187-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s187_crash(array $e): string
{
    $size = fn (string $name) => mb_strlen(trim($name)) > 13 ? ' s187-crash-long' : '';
    $side = fn (array $t, string $class) => '<span class="' . $class . $size($t['name']) . '"><strong>' . esc_html(trim($t['name'])) . '</strong></span>';
    $when = s187_time('Y-m-d', $e['ts']) === s187_day() ? 'hôm nay' : 'ngày ' . s187_time('d/m', $e['ts']);
    $say = $e['state'] === 'live' ? 'Đang đấu' : ($e['state'] === 'ft' ? 'Đã xong ' . $when : 'Vào trận ' . $when);
    return s187_event_open($e, 's187-crash')
        . $side($e['home'], 's187-crash-home') . $side($e['away'], 's187-crash-away')
        . '<span class="s187-crash-mid"><small>' . esc_html($say) . '</small><b>' . esc_html($e['state'] === 'ns' ? s187_time('H:i', $e['ts']) : s187_event_score($e, '-')) . '</b><small>' . esc_html(trim($e['league']['name'] . ', ' . ($e['format'] ?? ''), ', ')) . '</small></span>'
        . s187_event_close($e);
}

function s187_pair(array $e): string
{
    $none = 'Chờ xác định';
    if ($e['home']['name'] === $none && $e['away']['name'] === $none) {
        return '<i>' . esc_html(trim($e['league']['name'] . ', ' . s187_stage_vi($e), ', ')) . ', chưa rõ hai đội</i>';
    }
    return esc_html(trim($e['home']['name'])) . ' <i>gặp</i> ' . esc_html(trim($e['away']['name']));
}

function s187_slants(array $events, int $max): string
{
    $html = '';
    foreach (array_slice(s187_event_days($events), 0, $max, true) as $day => $items) {
        $rows = '';
        foreach (array_slice($items, 0, 7) as $e) {
            $rows .= '<li>' . s187_event_open($e, 's187-slant-row') . '<time>' . esc_html(s187_time('H:i', $e['ts'])) . '</time><span>' . s187_pair($e) . '</span>' . s187_event_close($e) . '</li>';
        }
        $more = count($items) - 7;
        $html .= '<section class="s187-slant"><h3><b>' . esc_html(s187_time('d', $items[0]['ts'])) . '</b><span>tháng ' . esc_html(s187_time('n', $items[0]['ts'])) . '<small>' . count($items) . ' trận</small></span></h3><ul>' . $rows . '</ul><p><a href="' . esc_url(s187_view_link(s187_view_key('es-day'), s187_time('Y-m-d', $items[0]['ts']))) . '">' . ($more > 0 ? 'Còn ' . $more . ' trận nữa' : 'Mở ngày này') . '</a></p></section>';
    }
    return $html;
}

function s187_shard(array $e): string
{
    $won = $e['away']['win'] ? 'away' : 'home';
    $lost = $won === 'home' ? 'away' : 'home';
    return s187_event_open($e, 's187-shard') . '<b>' . esc_html($e[$won]['score'] . '-' . $e[$lost]['score']) . '</b><strong>' . esc_html(trim($e[$won]['name'])) . '</strong><span>thắng ' . esc_html(trim($e[$lost]['name'])) . '</span><small>' . esc_html(s187_time('d/m', $e['ts']) . ', ' . $e['league']['name']) . '</small>' . s187_event_close($e);
}

function s187_stairs(array $rank): string
{
    $top = max(1, $rank[0]['w'] ?? 1);
    $html = '';
    foreach ($rank as $i => $r) {
        $html .= '<li><svg viewBox="0 0 100 300" preserveAspectRatio="none" aria-hidden="true"><path d="M0 ' . (300 - round(270 * $r['w'] / $top)) . 'L100 ' . (270 - round(270 * $r['w'] / $top)) . 'V300H0z"/></svg><span class="s187-stairs-say"><b>' . $r['w'] . '</b><small>thắng</small></span><strong>' . esc_html(trim($r['team']['name'])) . '</strong><span class="s187-stairs-lost">thua ' . $r['l'] . '</span></li>';
    }
    return '<ol class="s187-stairs">' . $html . '</ol>';
}

/* The results archive can contain absolute links from an earlier Local site. */
add_filter('clean_url', static function ($url, $original, $context) {
    if ($context !== 'display' || !preg_match('~^https?://t253[.]localhost:8960(/tran/[0-9]{8}-[0-9]+-[a-z0-9-]+/?)$~D', $original, $path)) {
        return $url;
    }
    return esc_attr(home_url($path[1]));
}, 10, 3);

// Prioritize the local typefaces used in the first viewport on this homepage.
add_action('wp_head', static function () {
    if (!is_front_page()) {
        return;
    }
    $fonts = array(
        'archivo-latin.woff2',
        'oswald-latin.woff2',
        'oswald-vietnamese.woff2',
        'archivo-vietnamese.woff2',
    );
    foreach ($fonts as $font) {
        $url = get_stylesheet_directory_uri() . '/assets/fonts/' . $font;
        echo '<link rel="preload" as="font" type="font/woff2" crossorigin href="' . esc_url($url) . '">' . "\n";
    }
}, 0);
