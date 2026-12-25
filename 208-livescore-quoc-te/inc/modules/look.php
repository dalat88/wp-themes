<?php
defined('ABSPATH') || exit;

const S108_ZONES = array('US' => 'America/New_York', 'BR' => 'America/Sao_Paulo', 'RU' => 'Europe/Moscow', 'AU' => 'Australia/Sydney', 'CA' => 'America/Toronto', 'MX' => 'America/Mexico_City', 'ID' => 'Asia/Jakarta', 'AR' => 'America/Argentina/Buenos_Aires', 'CL' => 'America/Santiago', 'ES' => 'Europe/Madrid', 'PT' => 'Europe/Lisbon', 'CN' => 'Asia/Shanghai', 'KZ' => 'Asia/Almaty', 'EC' => 'America/Guayaquil', 'UA' => 'Europe/Kiev', 'DE' => 'Europe/Berlin', 'CY' => 'Asia/Nicosia', 'UZ' => 'Asia/Tashkent', 'NZ' => 'Pacific/Auckland', 'MY' => 'Asia/Kuala_Lumpur', 'CD' => 'Africa/Kinshasa', 'XK' => 'Europe/Belgrade');
const S108_LANDS = array('au' => 'Châu Âu', 'phi' => 'Châu Phi', 'a' => 'Châu Á', 'uc' => 'Châu Đại Dương', 'bac' => 'Bắc và Trung Mỹ', 'nam' => 'Nam Mỹ');

function s108_local(int $ts, string $zone): string
{
    return wp_date('H:i', $ts, new DateTimeZone($zone));
}

function s108_place(array $league): array
{
    static $known = array();
    $code = strtoupper(substr((string) $league['flag'], 0, 2));
    if (isset($known[$code])) {
        return $known[$code];
    }
    $zone = S108_ZONES[$code] ?? '';
    if ($zone === '' && preg_match('/^[A-Z]{2}$/', $code)) {
        $zone = DateTimeZone::listIdentifiers(DateTimeZone::PER_COUNTRY, $code)[0] ?? '';
    }
    if ($zone === '') {
        return $known[$code] = array();
    }
    $spot = (new DateTimeZone($zone))->getLocation() ?: array();
    $lat = (float) ($spot['latitude'] ?? 0);
    $lon = (float) ($spot['longitude'] ?? 0);
    $land = array('Europe' => 'au', 'Africa' => 'phi', 'Asia' => 'a', 'Australia' => 'uc', 'Pacific' => 'uc', 'America' => $lat > 7.5 ? 'bac' : 'nam', 'Atlantic' => 'au', 'Indian' => 'phi')[strtok($zone, '/')] ?? '';
    if (in_array($code, array('AM', 'GE', 'AZ', 'CY', 'IL', 'KZ'), true)) {
        $land = 'au';
    }
    return $known[$code] = $land === '' ? array() : array('code' => $code, 'zone' => $zone, 'lat' => $lat, 'lon' => $lon, 'land' => $land);
}

function s108_ui_event(array $e): string
{
    $place = s108_place($e['league']);
    $side = fn (array $t) => '<span class="s108-leg-team' . ($t['win'] ? ' s108-leg-won' : '') . '">' . s108_logo($t, 22) . '<span>' . esc_html($t['name']) . '</span><b>' . esc_html((string) $t['score']) . '</b></span>';
    return s108_event_open($e, 's108-leg') . '<span class="s108-leg-time"><b>' . esc_html(s108_time('H:i', $e['ts'])) . '</b>' . ($place ? '<small>ở sân ' . esc_html(s108_local($e['ts'], $place['zone'])) . '</small>' : '') . '<i>' . esc_html($e['state'] === 'ns' ? s108_time('d/m', $e['ts']) : str_replace('Nghỉ giữa hiệp', 'Nghỉ', $e['label'])) . '</i></span>' . $side($e['home']) . $side($e['away']) . s108_event_close($e);
}

function s108_ui_post(array $p): string
{
    return '<article class="s108-mail"><a href="' . esc_url($p['url']) . '"><time datetime="' . esc_attr(s108_time('c', $p['ts'])) . '"><b>' . esc_html(s108_time('d', $p['ts'])) . '</b>' . esc_html(s108_time('m.Y', $p['ts'])) . '</time><div><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . '</p></div></a></article>';
}

function s108_regions(array $events): array
{
    $sets = array_fill_keys(array_keys(S108_LANDS), array()) + array('cup' => array());
    foreach ($events as $e) {
        $sets[s108_place($e['league'])['land'] ?? 'cup'][] = $e;
    }
    foreach ($sets as &$set) {
        usort($set, fn ($a, $b) => array(array('live' => 0, 'ns' => 1, 'ft' => 2)[$a['state']] ?? 3, -$a['hot'], $a['ts']) <=> array(array('live' => 0, 'ns' => 1, 'ft' => 2)[$b['state']] ?? 3, -$b['hot'], $b['ts']));
    }
    return $sets;
}

function s108_night(): string
{
    $hour = (int) gmdate('G') + (int) gmdate('i') / 60;
    $tilt = -23.44 * cos(2 * M_PI / 365 * ((int) gmdate('z') + 11));
    $tilt = abs($tilt) < 0.5 ? 0.5 : $tilt;
    $sun = (12 - $hour) * 15;
    $path = 'M0 ' . ($tilt < 0 ? -10 : 406);
    foreach (range(-30, 330, 6) as $lon) {
        $lat = rad2deg(atan(-cos(deg2rad($lon - $sun)) / tan(deg2rad($tilt))));
        $path .= 'L' . ($lon + 30) * 3 . ' ' . round(max(-10, min(406, (76 - $lat) * 3)), 1);
    }
    return $path . 'L1080 ' . ($tilt < 0 ? -10 : 406) . 'z';
}

function s108_map(array $events): string
{
    $spots = array();
    foreach ($events as $e) {
        $place = s108_place($e['league']);
        if ($place) {
            $spots[$place['code']] ??= $place + array('name' => $e['league']['country'], 'count' => 0, 'live' => 0);
            $spots[$place['code']]['count']++;
            $spots[$place['code']]['live'] += (int) ($e['state'] === 'live');
        }
    }
    uasort($spots, fn ($a, $b) => $b['count'] <=> $a['count']);
    $pins = '';
    foreach ($spots as $s) {
        $x = round(fmod($s['lon'] + 390, 360) * 3, 1);
        $y = round((76 - $s['lat']) * 3, 1);
        $r = round(4 + 1.9 * sqrt($s['count']), 1);
        $pins .= '<a href="#vung-' . $s['land'] . '" aria-label="' . esc_attr($s['name'] . ': ' . $s['count'] . ' trận') . '"><circle class="s108-pin' . ($s['live'] ? ' s108-pin-live' : '') . '" cx="' . $x . '" cy="' . $y . '" r="' . $r . '"><title>' . esc_html($s['name'] . ': ' . $s['count'] . ' trận') . '</title></circle></a>';
    }
    $marks = '';
    foreach (array(0, 45, 90, 135, 180, 225, 270, 315) as $lon) {
        $hour = fmod((int) gmdate('G') + $lon / 15, 24);
        $marks .= '<text x="' . ($lon + 30) * 3 . '" y="391">' . sprintf('%02d', $hour) . 'h</text>';
    }
    return '<div class="s108-map-roll"><svg class="s108-map" viewBox="0 0 1080 396" role="group" aria-label="Bản đồ các nước có trận hôm nay"><path class="s108-map-night" d="' . s108_night() . '"/><path class="s108-map-home" d="M408 8V372"/><g class="s108-map-hours" aria-hidden="true">' . $marks . '</g>' . $pins . '</svg></div>';
}

function s108_lands(array $sets): string
{
    $html = '';
    foreach (S108_LANDS as $key => $name) {
        $set = $sets[$key];
        $live = count(s108_event_pick($set, 'live'));
        $html .= '<section class="s108-land-col' . ($set ? '' : ' s108-land-dim') . ($live ? ' s108-land-now' : '') . '" id="vung-' . $key . '"><header><h2>' . $name . '</h2><p>' . count($set) . ' trận' . ($live ? ', ' . $live . ' đang đá' : '') . '</p></header>'
            . ($set ? implode('', array_map('s108_ui_event', array_slice($set, 0, 5))) : '<p class="s108-land-calm">Hôm nay chưa có trận ở vùng này.</p>')
            . (count($set) > 5 ? '<a class="s108-land-rest" href="' . esc_url(s108_url('fixtures')) . '">Xem thêm ' . (count($set) - 5) . ' trận</a>' : '') . '</section>';
    }
    return '<div class="s108-land-cols">' . $html . '</div>';
}

function s108_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s108-ribbon"><div>' . s108_crumbs() . '<h1>' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p>' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s108_match_head(array $m): string
{
    $e = $m['event'];
    $place = s108_place($e['league']);
    $side = fn (array $t) => '<div class="s108-goals-team">' . s108_logo($t, 72) . '<h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . esc_html($t['name']) . '</a>' : esc_html($t['name'])) . '</h2></div>';
    $league = $e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name']);
    $meta = array_filter(array($e['round'], s108_time('d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s108-goals s108-is-' . $e['state'] . '"><p class="s108-goals-league">' . $league . '</p><div class="s108-goals-row">' . $side($e['home']) . '<div class="s108-goals-mid"><strong>' . esc_html($e['state'] === 'ns' ? s108_time('H:i', $e['ts']) : s108_event_score($e)) . '</strong><span>' . esc_html($e['state'] === 'ns' ? s108_day_label(s108_time('Y-m-d', $e['ts'])) : $e['label']) . '</span>' . ($e['note'] !== '' ? '<small>' . esc_html($e['note']) . '</small>' : '') . '</div>' . $side($e['away']) . '</div>'
        . '<p class="s108-goals-zones"><span>Việt Nam <b>' . esc_html(s108_time('H:i', $e['ts'])) . '</b></span>' . ($place ? '<span>Giờ ở sân <b>' . esc_html(s108_local($e['ts'], $place['zone'])) . '</b></span>' : '') . '</p><p class="s108-goals-meta">' . esc_html(implode(', ', $meta)) . '</p></div>';
}
