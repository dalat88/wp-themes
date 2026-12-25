<?php
defined('ABSPATH') || exit;

const S258_CITIES = array('Hà Nội' => 'Asia/Ho_Chi_Minh', 'London' => 'Europe/London', 'Madrid' => 'Europe/Madrid', 'Riyadh' => 'Asia/Riyadh', 'Tokyo' => 'Asia/Tokyo', 'New York' => 'America/New_York');

const S258_WIRE_LEAGUES = array(39, 2, 140, 135, 78, 61, 3, 340, 45, 48, 143, 137, 81, 66, 1, 4, 5, 7, 9, 10, 15, 17, 24, 848, 525, 94, 96, 88, 144, 179, 203, 253, 262, 71, 128, 239, 13, 11, 307, 290, 98, 292, 296, 298, 274);

const S258_SHORES = array(
    'London' => 'Anh|Scotland|Xứ Wales|Bắc Ireland|Ireland|Bồ Đào Nha|Iceland',
    'Madrid' => 'Tây Ban Nha|Ý|Đức|Pháp|Hà Lan|Bỉ|Áo|Thuỵ Sĩ|Thuỵ Điển|Đan Mạch|Na Uy|Ba Lan|Séc|Croatia|Serbia|Slovakia|Slovenia|Hungary|Albania|San Marino',
    'Riyadh' => 'Ả Rập Xê Út|Qatar|Kuwait|Bahrain|Iraq|Thổ Nhĩ Kỳ',
    'Tokyo' => 'Nhật Bản|Hàn Quốc',
    'New York' => 'Mỹ|Canada|Mexico|Colombia|Brazil|Argentina|Jamaica|Ecuador|Peru|Chile|Uruguay|Paraguay',
    'Hà Nội' => 'Việt Nam|Thái Lan|Indonesia|Lào|Campuchia',
);

function s258_city_of(array $league): string
{
    $near = array(2 => 'Madrid', 3 => 'Madrid', 848 => 'Madrid', 4 => 'Madrid', 5 => 'Madrid', 525 => 'Madrid', 24 => 'Hà Nội', 13 => 'New York', 11 => 'New York', 9 => 'New York');
    if (isset($near[(int) $league['id']])) {
        return $near[(int) $league['id']];
    }
    foreach (S258_SHORES as $city => $lands) {
        if (in_array($league['country'], explode('|', $lands), true)) {
            return $city;
        }
    }
    return '';
}

function s258_time_in(string $zone, string $format, int $ts): string
{
    return (string) wp_date($format, $ts, new DateTimeZone($zone));
}

function s258_dark_in(string $zone): bool
{
    $hour = (int) s258_time_in($zone, 'G', time());
    return $hour < 6 || $hour >= 18;
}

function s258_gap_hours(string $zone): string
{
    $now = new DateTimeImmutable('now');
    $gap = ((new DateTimeZone($zone))->getOffset($now) - (new DateTimeZone('Asia/Ho_Chi_Minh'))->getOffset($now)) / 3600;
    return $gap ? ($gap < 0 ? ', chậm hơn' : ', nhanh hơn') . ' Hà Nội ' . abs($gap) . ' giờ' : ', cùng giờ với bạn';
}

function s258_clock(string $zone, int $ts = 0): string
{
    $ts = $ts ?: time();
    $hour = (int) s258_time_in($zone, 'G', $ts) % 12;
    $minute = (int) s258_time_in($zone, 'i', $ts);
    return '<svg class="s258-clock" viewBox="0 0 100 100" aria-hidden="true"><circle cx="50" cy="50" r="47"/><path class="s258-clock-ticks" d="M50.0 16.0L50.0 7.0M69.0 17.1L71.5 12.8M82.9 31.0L87.2 28.5M84.0 50.0L93.0 50.0M82.9 69.0L87.2 71.5M69.0 82.9L71.5 87.2M50.0 84.0L50.0 93.0M31.0 82.9L28.5 87.2M17.1 69.0L12.8 71.5M16.0 50.0L7.0 50.0M17.1 31.0L12.8 28.5M31.0 17.1L28.5 12.8"/><path class="s258-clock-hour" data-hour transform="rotate(' . ($hour * 30 + $minute / 2) . ' 50 50)" d="M50 55V27"/><path class="s258-clock-minute" data-minute transform="rotate(' . ($minute * 6) . ' 50 50)" d="M50 58V15"/><circle class="s258-clock-pin" cx="50" cy="50" r="4"/></svg>';
}

function s258_kicks(int $ts): string
{
    $out = '';
    foreach (S258_CITIES as $city => $zone) {
        $out .= '<li><span>' . esc_html($city) . '</span><b>' . esc_html(s258_time_in($zone, 'H:i', $ts)) . '</b><small>' . esc_html(s258_time_in($zone, 'd/m', $ts)) . '</small></li>';
    }
    return '<ul class="s258-kicks">' . $out . '</ul>';
}

function s258_ui_event(array $e): string
{
    $done = $e['home']['score'] !== '' && $e['away']['score'] !== '';
    $city = s258_city_of($e['league']);
    $there = $city !== '' && $city !== 'Hà Nội' ? '<small>' . esc_html(s258_time_in(S258_CITIES[$city], 'H:i', $e['ts']) . ' ' . $city) . '</small>' : '';
    $side = fn (array $t) => '<span class="s258-depart-team' . ($t['win'] ? ' s258-depart-won' : '') . '">' . s258_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span>' . ($done ? '<b>' . esc_html($t['score']) . '</b>' : '') . '</span>';
    return s258_event_open($e, 's258-depart') . '<span class="s258-depart-when"><b>' . esc_html(s258_time('H:i', $e['ts'])) . '</b>' . $there . '</span><span class="s258-depart-teams">' . $side($e['home']) . $side($e['away']) . '</span><span class="s258-depart-state">' . esc_html($e['state'] === 'ns' ? s258_time('d/m', $e['ts']) : $e['label']) . '</span>' . s258_event_close($e);
}

function s258_ui_post(array $p): string
{
    return '<article class="s258-letter"><time datetime="' . esc_attr(s258_time('c', $p['ts'])) . '"><b>' . esc_html(s258_time('d', $p['ts'])) . '</b>' . esc_html(s258_time('m/Y', $p['ts'])) . '</time><div><h3><a href="' . esc_url($p['url']) . '">' . esc_html($p['title']) . '</a></h3><p>' . esc_html($p['lead']) . '</p>' . ($p['cat'] !== '' ? '<a class="s258-letter-cat" href="' . esc_url($p['cat_url']) . '">' . esc_html($p['cat']) . '</a>' : '') . '</div></article>';
}

function s258_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s258-canvas-head">' . s258_crumbs() . '<div class="s258-canvas-face" data-clock="Asia/Ho_Chi_Minh">' . s258_clock('Asia/Ho_Chi_Minh') . '<div><h1 class="s258-canvas-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s258-canvas-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></div></header>';
}

function s258_match_head(array $m): string
{
    $e = $m['event'];
    $open = $e['state'] === 'ns' || $e['home']['score'] === '';
    $side = fn (array $t) => '<div class="s258-faceoff-side">' . s258_logo($t, 96) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $meta = array_filter(array($e['league']['name'], $e['round'], $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s258-faceoff s258-is-' . esc_attr($e['state']) . '"><p>' . esc_html(implode('. ', $meta)) . '</p><div class="s258-faceoff-row">' . $side($e['home']) . '<div class="s258-faceoff-score"><strong>' . esc_html($open ? s258_time('H:i', $e['ts']) : $e['home']['score'] . '–' . $e['away']['score']) . '</strong><b>' . esc_html($e['label']) . '</b>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</div>' . $side($e['away']) . '</div><h3>Giờ bóng lăn ở từng nơi</h3>' . s258_kicks($e['ts']) . '</div>';
}

function s258_story(array $s, string $class = ''): string
{
    $e = $s['event'];
    $title = esc_html($s['title']);
    $city = s258_city_of($e['league']);
    $there = $city !== '' && $city !== 'Hà Nội' ? '<span>' . esc_html($city . ' ' . s258_time_in(S258_CITIES[$city], 'H:i', $e['ts'])) . '</span>' : '';
    return '<article class="s258-wire"><p class="s258-wire-time">' . $there . '<span>Hà Nội ' . esc_html(s258_time('H:i d/m', $e['ts'])) . '</span></p><h3>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . $title . '</a>' : $title) . '</h3><p class="s258-wire-score" aria-hidden="true">' . s258_logo($e['home'], 28) . '<b>' . esc_html($e['home']['score'] . '–' . $e['away']['score']) . '</b>' . s258_logo($e['away'], 28) . '</p><p class="s258-wire-text">' . esc_html($s['kind'] . ', ' . $e['league']['name']) . '</p></article>';
}

function s258_warm(int $back): void
{
    $paths = array('football/hot.json', 'football/video/live.json', 'football/video/news.json', 'football/video/playlists.json');
    foreach (range(0, $back) as $i) {
        $paths[] = s258_fb_path('fixtures', s258_day(-$i));
        $paths[] = s258_fb_path('odds', s258_day(-$i));
    }
    S258_Feed::many($paths);
}
