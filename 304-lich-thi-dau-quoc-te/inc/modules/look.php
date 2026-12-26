<?php
defined('ABSPATH') || exit;

const S114_CODES = array(
    'argentina' => 'ARG', 'australia' => 'AUS', 'austria' => 'AUT', 'bahrain' => 'BHR', 'belgium' => 'BEL', 'brazil' => 'BRA', 'cambodia' => 'CAM', 'cameroon' => 'CMR', 'canada' => 'CAN', 'china' => 'CHN', 'colombia' => 'COL', 'croatia' => 'CRO', 'czech republic' => 'CZE', 'denmark' => 'DEN', 'egypt' => 'EGY', 'england' => 'ENG', 'france' => 'FRA', 'germany' => 'GER', 'ghana' => 'GHA', 'greece' => 'GRE',
    'indonesia' => 'IDN', 'iran' => 'IRN', 'iraq' => 'IRQ', 'ireland' => 'IRL', 'italy' => 'ITA', 'ivory coast' => 'CIV', 'japan' => 'JPN', 'jordan' => 'JOR', 'kuwait' => 'KUW', 'kyrgyzstan' => 'KGZ', 'laos' => 'LAO', 'lebanon' => 'LBN', 'malaysia' => 'MAS', 'mexico' => 'MEX', 'morocco' => 'MAR', 'netherlands' => 'NED', 'nigeria' => 'NGA', 'north korea' => 'PRK', 'norway' => 'NOR', 'oman' => 'OMA', 'palestine' => 'PLE',
    'philippines' => 'PHI', 'poland' => 'POL', 'portugal' => 'POR', 'qatar' => 'QAT', 'saudi arabia' => 'KSA', 'scotland' => 'SCO', 'senegal' => 'SEN', 'serbia' => 'SRB', 'singapore' => 'SGP', 'slovenia' => 'SVN', 'south korea' => 'KOR', 'spain' => 'ESP', 'sweden' => 'SWE', 'switzerland' => 'SUI', 'syria' => 'SYR', 'tajikistan' => 'TJK', 'thailand' => 'THA', 'turkey' => 'TUR', 'ukraine' => 'UKR',
    'united arab emirates' => 'UAE', 'uruguay' => 'URU', 'usa' => 'USA', 'uzbekistan' => 'UZB', 'vietnam' => 'VIE', 'wales' => 'WAL', 'yemen' => 'YEM',
    'albania' => 'ALB', 'algeria' => 'ALG', 'belarus' => 'BLR', 'bolivia' => 'BOL', 'bosnia & herzegovina' => 'BIH', 'cape verde islands' => 'CPV', 'chile' => 'CHI', 'congo dr' => 'COD', 'costa rica' => 'CRC', 'curacao' => 'CUW', 'cyprus' => 'CYP', 'czechia' => 'CZE', 'ecuador' => 'ECU', 'finland' => 'FIN', 'fyr macedonia' => 'MKD', 'georgia' => 'GEO', 'haiti' => 'HAI', 'honduras' => 'HON', 'hong kong' => 'HKG', 'hungary' => 'HUN',
    'iceland' => 'ISL', 'israel' => 'ISR', 'jamaica' => 'JAM', 'kosovo' => 'KVX', 'mali' => 'MLI', 'montenegro' => 'MNE', 'new zealand' => 'NZL', 'north macedonia' => 'MKD', 'panama' => 'PAN', 'paraguay' => 'PAR', 'peru' => 'PER', 'romania' => 'ROU', 'slovakia' => 'SVK', 'south africa' => 'RSA', 'tunisia' => 'TUN', 'turkiye' => 'TUR', 'turkmenistan' => 'TKM', 'venezuela' => 'VEN',
);

function s114_code(string $name): string
{
    $plain = trim(mb_strtolower(remove_accents($name)));
    $plain = (string) preg_replace('/ (?:u\d{2}|w)$/', '', $plain);
    if (isset(S114_CODES[$plain])) {
        return S114_CODES[$plain];
    }
    $words = array_values(array_filter(preg_split('/[^a-z0-9]+/', $plain) ?: array(), fn ($w) => $w !== '' && !in_array($w, array('fc', 'cf', 'sc', 'ac', 'afc', 'al', 'the', 'club', 'de', 'fk', 'sk'), true)));
    $words = $words ?: array($plain);
    $code = count($words) > 2 ? $words[0][0] . $words[1][0] . $words[2][0] : (count($words) === 2 ? substr($words[0], 0, 2) . $words[1][0] : substr($words[0], 0, 3));
    return strtoupper($code);
}

function s114_cup_name(array $l): string
{
    return (int) $l['id'] === 10 ? 'Giao hữu quốc tế' : $l['name'];
}

function s114_ticket_side(array $t, string $at): string
{
    return '<span class="s114-fly-side s114-fly-' . $at . ($t['win'] ? ' s114-fly-won' : '') . '"><b>' . esc_html(s114_code($t['name'])) . '</b><span>' . esc_html($t['name']) . '</span></span>';
}

function s114_ui_event(array $e): string
{
    $score = s114_event_score($e);
    $path = $score === '–' ? '<span class="s114-fly-path" aria-hidden="true"></span>' : '<strong class="s114-fly-score">' . esc_html($score) . '</strong>';
    return s114_event_open($e, 's114-fly')
        . '<span class="s114-fly-strip"><span>' . esc_html(s114_cup_name($e['league'])) . '</span><span>' . esc_html(str_replace(array('League Phase', 'Friendly International'), array('Vòng phân hạng lượt', 'Giao hữu'), $e['round'])) . '</span></span>'
        . '<span class="s114-fly-main">' . s114_ticket_side($e['home'], 'from') . $path . s114_ticket_side($e['away'], 'to') . '</span>'
        . '<span class="s114-fly-stub"><small>' . esc_html(time() - $e['ts'] > 200 * DAY_IN_SECONDS ? s114_time('d/m/Y', $e['ts']) : s114_weekday(s114_time('Y-m-d', $e['ts']), true) . ' ' . s114_time('d/m', $e['ts'])) . '</small><b>' . esc_html(s114_time('H:i', $e['ts'])) . '</b><small class="s114-fly-say">' . esc_html($e['state'] === 'ns' ? 'giờ VN' : $e['label']) . '</small></span>'
        . s114_event_close($e);
}

function s114_bars(string $seed): string
{
    $hash = md5($seed) . md5(strrev($seed));
    $x = 0;
    $html = '';
    foreach (str_split($hash) as $c) {
        $n = hexdec($c);
        $w = 1 + $n % 4;
        $html .= '<rect x="' . $x . '" y="0" width="' . $w . '" height="40"/>';
        $x += $w + 1 + intdiv($n, 6);
    }
    return '<svg class="s114-bars" viewBox="0 0 ' . $x . ' 40" preserveAspectRatio="none" aria-hidden="true">' . $html . '</svg>';
}

function s114_pass(array $e): string
{
    $cell = fn (string $name, string $value) => $value === '' ? '' : '<div><dt>' . esc_html($name) . '</dt><dd>' . esc_html($value) . '</dd></div>';
    $day = s114_weekday(s114_time('Y-m-d', $e['ts'])) . ', ' . s114_time('d/m/Y', $e['ts']);
    $side = fn (array $t, string $word) => '<div class="s114-pass-side"><p>' . esc_html($word) . '</p><strong>' . esc_html(s114_code($t['name'])) . '</strong><span>' . s114_logo($t, 28) . esc_html($t['name']) . '</span></div>';
    $link = $e['url'] !== '' ? '<a class="s114-button" href="' . esc_url($e['url']) . '">Xem trận<span class="s114-sr"> ' . esc_html(s114_event_words($e)) . '</span></a>' : ($e['league']['url'] !== '' ? '<a class="s114-button" href="' . esc_url($e['league']['url']) . '">Lịch của giải</a>' : '');
    return '<article class="s114-pass"><header><h2>' . esc_html(s114_cup_name($e['league'])) . '</h2><p>' . esc_html(str_replace(array('League Phase', 'Friendly International'), array('Vòng phân hạng lượt', 'Giao hữu'), $e['round'])) . '</p></header>'
        . '<div class="s114-pass-main"><div class="s114-pass-route">' . $side($e['home'], 'Chủ nhà') . '<svg viewBox="0 0 220 80" aria-hidden="true"><path d="M8 66Q110-22 212 66"/><circle cx="8" cy="66" r="5"/><circle cx="212" cy="66" r="5"/><circle class="s114-pass-ball" cx="110" cy="22" r="10"/></svg>' . $side($e['away'], 'Khách') . '</div>'
        . '<dl>' . $cell('Ngày', $day) . $cell('Bóng lăn', s114_time('H:i', $e['ts']) . ' giờ Việt Nam') . $cell('Sân', rtrim($e['venue'], ', ')) . '</dl></div>'
        . '<div class="s114-pass-stub"><p>' . esc_html(s114_code($e['home']['name']) . ' ' . s114_code($e['away']['name'])) . '</p><b>' . esc_html(s114_time('d', $e['ts'])) . '</b><span>tháng ' . esc_html(s114_time('n', $e['ts'])) . '</span>' . $link . s114_bars($e['sport'] . $e['id']) . '</div></article>';
}

function s114_ui_post(array $p): string
{
    return '<article class="s114-ticket"><a href="' . esc_url($p['url']) . '"><span class="s114-ticket-cat">' . esc_html($p['cat']) . '</span><h3>' . esc_html($p['title']) . '</h3><time datetime="' . esc_attr(s114_time('c', $p['ts'])) . '">' . esc_html(s114_time('d/m/Y', $p['ts'])) . '</time></a></article>';
}

function s114_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s114-leaf-head">' . s114_crumbs() . '<div class="s114-leaf-top"><div><h1 class="s114-leaf-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s114-leaf-lead">' . esc_html($lead) . '</p>' : '') . '</div>' . ($side !== '' ? $side : s114_bars($title)) . '</div></header>';
}

function s114_trips(array $leagues, int $max): array
{
    $out = array();
    S114_Feed::many(array_map(fn ($id) => "football/standings/$id.json", $leagues));
    $known = s114_fb_leagues()['items'];
    $years = array();
    foreach ($leagues as $id) {
        $years[$id] = max(s114_fb_season((int) $id), (int) ($known[$id]['season'] ?? 0));
    }
    S114_Feed::many(array_map(fn ($id) => "football/leagues/$id/{$years[$id]}.json", $leagues));
    foreach ($leagues as $id) {
        $season = s114_fb_league((int) $id, $years[$id]);
        $next = array_values(array_filter($season['items'], fn ($e) => $e['state'] === 'live' || ($e['state'] === 'ns' && $e['ts'] > time())));
        if ($next) {
            $out[] = array('league' => $season['league'], 'items' => array_slice($next, 0, $max), 'all' => count($next), 'last' => $next[count($next) - 1]['ts']);
        }
    }
    usort($out, fn ($a, $b) => $a['items'][0]['ts'] <=> $b['items'][0]['ts']);
    return $out;
}

// Prioritize the local typefaces used in the first viewport on this homepage.
add_action('wp_head', static function () {
    if (!is_front_page()) {
        return;
    }
    $fonts = array(
        'ibm-plex-latin.woff2',
        'space-grotesk-latin-ext.woff2',
        'space-grotesk-latin.woff2',
        'space-grotesk-vietnamese.woff2',
        'ibm-plex-vietnamese.woff2',
        'ibm-plex-latin-ext.woff2',
    );
    foreach ($fonts as $font) {
        $url = get_stylesheet_directory_uri() . '/assets/fonts/' . $font;
        echo '<link rel="preload" as="font" type="font/woff2" crossorigin href="' . esc_url($url) . '">' . "\n";
    }
}, 0);
