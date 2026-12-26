<?php
defined('ABSPATH') || exit;

const S256_HOME_LEAGUES = array(340, 637, 341, 24);

const S256_PRINTS = array(
    'Thắng đậm' => array('sun', 'M150 190L-249 159 -239 97zM150 190L-220 37 -191 -19zM150 190L-154 -70 -110 -114zM150 190L-59 -151 -3 -180zM150 190L57 -199 119 -209zM150 190L181 -209 243 -199zM150 190L303 -180 359 -151zM150 190L410 -114 454 -70zM150 190L491 -19 520 37zM150 190L539 97 549 159z'),
    'Mưa bàn thắng' => array('dots', 'M0 20a15 15 0 1 0 30 0 15 15 0 1 0-30 0zM50 20a15 15 0 1 0 30 0 15 15 0 1 0-30 0zM100 20a15 15 0 1 0 30 0 15 15 0 1 0-30 0zM150 20a15 15 0 1 0 30 0 15 15 0 1 0-30 0zM200 20a15 15 0 1 0 30 0 15 15 0 1 0-30 0zM250 20a15 15 0 1 0 30 0 15 15 0 1 0-30 0zM25 65a15 15 0 1 0 30 0 15 15 0 1 0-30 0zM75 65a15 15 0 1 0 30 0 15 15 0 1 0-30 0zM125 65a15 15 0 1 0 30 0 15 15 0 1 0-30 0zM175 65a15 15 0 1 0 30 0 15 15 0 1 0-30 0zM225 65a15 15 0 1 0 30 0 15 15 0 1 0-30 0zM275 65a15 15 0 1 0 30 0 15 15 0 1 0-30 0zM0 110a15 15 0 1 0 30 0 15 15 0 1 0-30 0zM50 110a15 15 0 1 0 30 0 15 15 0 1 0-30 0zM100 110a15 15 0 1 0 30 0 15 15 0 1 0-30 0zM150 110a15 15 0 1 0 30 0 15 15 0 1 0-30 0zM200 110a15 15 0 1 0 30 0 15 15 0 1 0-30 0zM250 110a15 15 0 1 0 30 0 15 15 0 1 0-30 0zM25 155a15 15 0 1 0 30 0 15 15 0 1 0-30 0zM75 155a15 15 0 1 0 30 0 15 15 0 1 0-30 0zM125 155a15 15 0 1 0 30 0 15 15 0 1 0-30 0zM175 155a15 15 0 1 0 30 0 15 15 0 1 0-30 0zM225 155a15 15 0 1 0 30 0 15 15 0 1 0-30 0zM275 155a15 15 0 1 0 30 0 15 15 0 1 0-30 0z'),
    'Bất ngờ' => array('bolt', 'M0 200 110 20 130 96 300 0 178 178 156 108z'),
    'Ngược dòng' => array('turn', 'M0 150h196a40 40 0 0 0 0-80h-60v34L60 50l76-54v34h60a80 80 0 0 1 0 160H0z'),
    'Chia điểm' => array('half', 'M0 200 300 0v200z'),
);

function s256_ui_event(array $e): string
{
    $done = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $side = fn (array $t) => '<span class="s256-plate-team' . ($t['win'] ? ' s256-plate-won' : '') . '">' . s256_logo($t, 26) . '<span>' . esc_html($t['name']) . '</span>' . ($done ? '<b>' . esc_html($t['score']) . '</b>' : '') . '</span>';
    return s256_event_open($e, 's256-plate') . '<span class="s256-plate-when"><b>' . esc_html($e['state'] === 'ns' || !$done ? s256_time('H:i', $e['ts']) : $e['label']) . '</b><small>' . esc_html(s256_time('d/m', $e['ts'])) . '</small></span><span class="s256-plate-teams">' . $side($e['home']) . $side($e['away']) . '</span>' . s256_event_close($e);
}

function s256_ui_post(array $p): string
{
    return '<article class="s256-notice"><p class="s256-notice-top"><time datetime="' . esc_attr(s256_time('c', $p['ts'])) . '">' . esc_html(s256_time('d/m/Y', $p['ts'])) . '</time>' . ($p['cat'] !== '' ? ' <a href="' . esc_url($p['cat_url']) . '">' . esc_html($p['cat']) . '</a>' : '') . '</p><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p></article>';
}

function s256_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s256-leaf-head"><div class="s256-banner"><h1 class="s256-leaf-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s256-leaf-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div>' . s256_crumbs() . '</header>';
}

function s256_match_head(array $m): string
{
    $e = $m['event'];
    $open = $e['state'] === 'ns' || $e['home']['score'] === '';
    $side = fn (array $t, string $at) => '<div class="s256-faceoff-side s256-faceoff-' . $at . '">' . s256_logo($t, 104) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2><strong>' . esc_html($open ? '' : $t['score']) . '</strong></div>';
    $meta = array_filter(array($e['league']['name'], $e['round'], s256_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s256-faceoff s256-is-' . esc_attr($e['state']) . '">' . $side($e['home'], 'home') . $side($e['away'], 'away') . '<p class="s256-faceoff-state"><b>' . esc_html($open ? s256_time('H:i', $e['ts']) : $e['label']) . '</b>' . ($e['note'] !== '' ? ' <span>' . esc_html($e['note']) . '</span>' : '') . '</p><p class="s256-faceoff-meta">' . esc_html(implode('. ', $meta)) . '</p></div>';
}

function s256_story(array $s, string $class = ''): string
{
    $e = $s['event'];
    $title = esc_html($s['title']);
    $art = S256_PRINTS[$s['kind']] ?? array('steps', 'M0 200v-50h60v-34h60V82h60V48h60V14h60v186z');
    return '<article class="s256-print s256-print-' . esc_attr($art[0]) . '"><div class="s256-print-text"><p>' . esc_html($s['kind']) . ', ' . esc_html(s256_time('d/m', $e['ts'])) . '</p><h3>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $title . '</a>' : $title) . '</h3></div><div class="s256-print-art" aria-hidden="true"><svg viewBox="0 0 300 200" preserveAspectRatio="xMidYMax slice"><path d="' . esc_attr($art[1]) . '"/></svg>' . s256_logo($e['home'], 46) . '<b>' . esc_html($e['home']['score'] . '–' . $e['away']['score']) . '</b>' . s256_logo($e['away'], 46) . '</div><p class="s256-print-foot">' . esc_html($e['league']['name']) . '</p></article>';
}

function s256_warm(int $back, int $ahead, array $tables): void
{
    $paths = array('football/hot.json', 'football/video/live.json', 'football/video/news.json', 'football/video/playlists.json');
    foreach (range(-$back, $ahead) as $i) {
        $paths[] = s256_fb_path('fixtures', s256_day($i));
        if ($i < 1) {
            $paths[] = s256_fb_path('odds', s256_day($i));
        }
    }
    foreach ($tables as $id) {
        $paths[] = 'football/standings/' . $id . '.json';
    }
    S256_Feed::many($paths);
}

function s256_view_stories(array $args, string $tail): ?array
{
    $day = s256_day_tail($tail, -10, 0);
    if ($day === '') {
        return null;
    }
    $list = $tail === '' ? s256_stories_fresh(16, S256_HOME_LEAGUES) : s256_stories($day, 16, S256_HOME_LEAGUES);
    return array(
        'html' => s256_day_nav(s256_view()['key'] ?: s256_view_key('stories'), $day, -10, 0) . s256_stamp($list) . ($list['items'] ? '<div class="s256-stories">' . implode('', array_map('s256_story', $list['items'])) . '</div>' : s256_state($list, 'Ngày này trong nước không có trận nào kết thúc. Bấm ngày khác ở hàng trên.')),
        'index' => (bool) $list['items'], 'ttl' => 300,
    ) + ($tail !== '' ? array('title' => 'Tin bóng đá Việt Nam ' . s256_weekday($day) . ' ' . s256_time('d/m/Y', s256_day_ts($day)), 'lead' => count($list['items']) . ' tấm tranh in từ kết quả trong ngày.') : array());
}

// Prioritize the local typefaces used in the first viewport on this homepage.
add_action('wp_head', static function () {
    if (!is_front_page()) {
        return;
    }
    $fonts = array(
        'be-vietnam-pro-400-latin.woff2',
        'oswald-latin.woff2',
        'be-vietnam-pro-600-latin.woff2',
        'be-vietnam-pro-800-latin.woff2',
        'oswald-vietnamese.woff2',
        'be-vietnam-pro-400-vietnamese.woff2',
    );
    foreach ($fonts as $font) {
        $url = get_stylesheet_directory_uri() . '/assets/fonts/' . $font;
        echo '<link rel="preload" as="font" type="font/woff2" crossorigin href="' . esc_url($url) . '">' . "\n";
    }
}, 0);
