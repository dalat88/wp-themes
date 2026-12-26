<?php
defined('ABSPATH') || exit;

const S249_SEGMENTS = array('M4 2h12', 'M18 4v12', 'M18 20v12', 'M4 34h12', 'M2 20v12', 'M2 4v12', 'M4 18h12');
const S249_DIGITS = array('0' => '012345', '1' => '12', '2' => '01346', '3' => '01236', '4' => '1256', '5' => '02356', '6' => '023456', '7' => '012', '8' => '0123456', '9' => '012356', '-' => '6');

function s249_led(string $text, string $class = ''): string
{
    $x = 2;
    $on = $off = '';
    foreach (str_split($text) as $c) {
        if ($c === ':') {
            $on .= 'M' . ($x + 3) . ' 11v2M' . ($x + 3) . ' 23v2';
            $x += 11;
            continue;
        }
        foreach (S249_SEGMENTS as $i => $d) {
            preg_match('/^M(\d+) (.+)$/', $d, $p);
            $path = 'M' . ($x + (int) $p[1]) . ' ' . $p[2];
            if (str_contains(S249_DIGITS[$c] ?? '', (string) $i)) {
                $on .= $path;
            } elseif ($c !== '-') {
                $off .= $path;
            }
        }
        $x += 26;
    }
    return '<svg class="s249-led' . ($class !== '' ? ' ' . esc_attr($class) : '') . '" viewBox="0 0 ' . ($x - 2) . ' 36" aria-hidden="true"><path class="s249-led-off" d="' . $off . '"/><path d="' . $on . '"/></svg>';
}

function s249_minute(array $e): string
{
    return preg_match('/\d+/', $e['label'], $m) ? $m[0] : '--';
}

function s249_big_first(array $a, array $b): int
{
    $top = array_flip(S249_SITE['top_leagues']);
    $rank = fn ($e) => array(isset($top[$e['league']['id']]) ? 0 : (preg_match('/ nữ| U\d\d/u', $e['home']['name']) ? 2 : 1), -$e['hot'], $e['ts']);
    return $rank($a) <=> $rank($b);
}

function s249_tallies(array $m): string
{
    $n = array_fill_keys(array('home', 'away'), array('goal' => 0, 'yellow' => 0, 'red' => 0, 'sub' => 0));
    foreach ($m['events'] as $v) {
        if (isset($n[$v['side']][$v['kind']])) {
            $n[$v['side']][$v['kind']]++;
        }
    }
    $cells = '';
    foreach (array('yellow' => 'Thẻ vàng', 'red' => 'Thẻ đỏ', 'sub' => 'Thay người') as $key => $name) {
        $cells .= '<div class="s249-tally-' . $key . '"><dt>' . $name . '</dt><dd>' . $n['home'][$key] . '</dd><dd>' . $n['away'][$key] . '</dd></div>';
    }
    return '<dl class="s249-tallies"><div><dt>Bàn</dt><dd>' . esc_html((string) $m['event']['home']['score']) . '</dd><dd>' . esc_html((string) $m['event']['away']['score']) . '</dd></div>' . $cells . '</dl>';
}

function s249_board_home(): string
{
    $centre = s249_centre(2);
    $day = s249_fb_day(s249_day());
    $soon = array_values(array_filter(s249_event_pick($day['items'], 'ns'), fn ($e) => $e['ts'] > time()));
    usort($soon, 's249_big_first');
    $html = '';
    $shown = array();
    foreach ($centre['items'] as $m) {
        $html .= s249_big_board($m);
        $shown[$m['event']['id']] = true;
    }
    $wait = count($centre['items']) < 2 ? array_slice($soon, 0, 2) : array();
    usort($wait, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    foreach ($wait as $e) {
        $html .= s249_wait_board($e);
        $shown[$e['id']] = true;
    }
    $left = fn (array $set) => array_values(array_filter($set, fn ($e) => !isset($shown[$e['id']])));
    $live = $left($centre['all'] ?? array());
    usort($live, 's249_big_first');
    $soon = array_slice($left($soon), 0, 8);
    usort($soon, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    $done = s249_event_pick($day['items'], 'ft');
    usort($done, 's249_big_first');
    $rows = fn (array $set) => $set ? '<div class="s249-grouping-list">' . implode('', array_map('s249_ui_event', $set)) . '</div>' : '';
    return s249_live('board', ($html !== '' ? '<div class="s249-boards' . (count($centre['items']) === 1 && count($wait) === 2 ? ' s249-boards-three' : '') . '">' . $html . '</div>' : s249_none($day, 'Hôm nay chưa có trận nào trên bảng.'))
        . s249_section('Đang đá ở các sân khác', $rows(array_slice($live, 0, 10)), s249_url('live'), 'Tất cả tỷ số live')
        . s249_section('Chờ vào sân', $rows($soon), s249_url('fixtures'), 'Lịch đấu')
        . s249_section('Còi mãn cuộc', $rows(array_slice($done, 0, 6)), s249_url('results'), 'Kết quả'), true, s249_day());
}

function s249_big_board(array $m): string
{
    $e = $m['event'];
    $last = '';
    foreach (array_slice(array_reverse($m['events']), 0, 4) as $v) {
        $last .= '<li><b>' . esc_html($v['min']) . '</b>' . esc_html($v['text'] . ($v['player'] !== '' ? ', ' . $v['player'] : '')) . '</li>';
    }
    return '<article class="s249-scoreboard-big"><header><span>' . esc_html($e['league']['name']) . '</span><span>' . esc_html($e['label']) . '</span></header><div class="s249-scoreboard-face"><div class="s249-scoreboard-clock">' . s249_led(s249_minute($e)) . '<small>' . (s249_minute($e) === '--' ? 'đồng hồ dừng' : 'phút') . '</small></div><div class="s249-scoreboard-names"><h2>' . esc_html($e['home']['name']) . '</h2><h2>' . esc_html($e['away']['name']) . '</h2></div>' . s249_tallies($m) . '</div>' . ($last !== '' ? '<ul>' . $last . '</ul>' : '') . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">Mở bảng trận này' . s249_icon('go', 16) . '</a>' : '') . '</article>';
}

function s249_wait_board(array $e): string
{
    $min = max(0, (int) ceil(($e['ts'] - time()) / 60));
    return '<article class="s249-scoreboard-big s249-scoreboard-wait"><header><span>' . esc_html($e['league']['name']) . '</span><span>Bóng lăn ' . esc_html(s249_time('H:i', $e['ts'])) . '</span></header><div class="s249-scoreboard-face"><div class="s249-scoreboard-clock" data-wait="' . (int) $e['ts'] . '">' . s249_led((string) $min) . '<small>phút nữa</small></div><div class="s249-scoreboard-names"><h2>' . esc_html($e['home']['name']) . '</h2><h2>' . esc_html($e['away']['name']) . '</h2></div></div>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">Xem trước trận' . s249_icon('go', 16) . '</a>' : '') . '</article>';
}

function s249_ui_event(array $e): string
{
    $face = match ($e['state']) {
        'ns' => s249_led(s249_time('H:i', $e['ts'])),
        'live' => s249_led(s249_minute($e)),
        'ft' => s249_led($e['home']['score'] . '-' . $e['away']['score']),
        default => s249_led('--'),
    };
    $side = fn (array $t) => '<span class="' . ($t['win'] ? 's249-plate-won' : '') . '">' . esc_html($t['name']) . ($e['state'] === 'live' ? '<b>' . esc_html((string) $t['score']) . '</b>' : '') . '</span>';
    return s249_event_open($e, 's249-plate') . '<span class="s249-plate-led">' . $face . '</span><span class="s249-plate-teams">' . $side($e['home']) . $side($e['away']) . '</span><small><span>' . esc_html($e['league']['name']) . '</span><b>' . esc_html($e['state'] === 'ns' ? s249_time('d/m', $e['ts']) : $e['label']) . '</b></small>' . s249_event_close($e);
}

function s249_ui_post(array $p): string
{
    return '<article class="s249-minute-note"><time datetime="' . esc_attr(s249_time('c', $p['ts'])) . '">' . esc_html(s249_time('d/m/Y', $p['ts'])) . '</time><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p></article>';
}

function s249_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s249-document-head"><div class="s249-held"><h1 class="s249-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s249-document-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . s249_crumbs() . $side . '</header>';
}

function s249_group_head(array $group): string
{
    $l = $group['league'];
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    return '<header class="s249-grouping-head"><span class="s249-grouping-count">' . count($group['items']) . '</span><h3 class="s249-grouping-name">' . $name . '</h3>' . ($l['country'] !== '' ? '<small>' . esc_html($l['country']) . '</small>' : '') . s249_league_mark($l) . '</header>';
}

function s249_match_head(array $m): string
{
    $e = $m['event'];
    $team = fn (array $t) => '<div class="s249-bench">' . s249_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $led = match ($e['state']) {
        'ns' => s249_time('H:i', $e['ts']),
        'off' => '--',
        default => $e['home']['score'] . '-' . $e['away']['score'],
    };
    $meta = array_filter(array($e['league']['name'], $e['round'], s249_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : '', $e['note']));
    return '<div class="s249-official s249-is-' . esc_attr($e['state']) . '">' . $team($e['home']) . '<div class="s249-official-led"><span class="s249-sr">' . esc_html($led) . '</span>' . s249_led($led) . '<b>' . esc_html($e['state'] === 'ns' ? 'Chưa bóng lăn' : $e['label']) . '</b></div>' . $team($e['away']) . ($m['events'] ? s249_tallies($m) : '') . '<p>' . esc_html(implode(' · ', $meta)) . '</p></div>';
}

// Prioritize the local typefaces used in the first viewport on this homepage.
add_action('wp_head', static function () {
    if (!is_front_page()) {
        return;
    }
    $fonts = array(
        'saira-latin.woff2',
        'saira-vietnamese.woff2',
    );
    foreach ($fonts as $font) {
        $url = get_stylesheet_directory_uri() . '/assets/fonts/' . $font;
        echo '<link rel="preload" as="font" type="font/woff2" crossorigin href="' . esc_url($url) . '">' . "\n";
    }
}, 0);
