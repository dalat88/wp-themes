<?php
defined('ABSPATH') || exit;

const S147_LINES = array(39 => 1, 140 => 2, 135 => 3, 78 => 4, 61 => 5, 2 => 6, 3 => 7, 848 => 8);

const S147_STATIONS = array(
    'newcastle' => array('Newcastle', 430, 50, 'r', 39, array(34, 746)),
    'leeds' => array('Leeds', 430, 112, 'r', 39, array(63)),
    'manchester' => array('Manchester', 378, 164, 'r', 39, array(33, 50)),
    'liverpool' => array('Liverpool', 300, 164, 'l', 39, array(40, 45)),
    'birmingham' => array('Birmingham', 378, 242, 'l', 39, array(66)),
    'london' => array('London', 440, 304, 'r', 39, array(42, 47, 49, 52, 36, 55, 48)),
    'brighton' => array('Brighton', 440, 362, 'l', 39, array(51)),
    'lille' => array('Lille', 560, 330, 'r', 61, array(79)),
    'paris' => array('Paris', 560, 402, 'a', 61, array(85, 114)),
    'rennes' => array('Rennes', 420, 426, 'l', 61, array(94)),
    'strasbourg' => array('Strasbourg', 684, 402, 'b', 61, array(95)),
    'lyon' => array('Lyon', 620, 486, 'r', 61, array(80)),
    'marseille' => array('Marseille', 620, 574, 'l', 61, array(81)),
    'nice' => array('Nice', 700, 574, 'b', 61, array(84, 91)),
    'la-coruna' => array('La Coruña', 150, 530, 'a', 140, array(544)),
    'bilbao' => array('Bilbao', 290, 530, 'a', 140, array(531)),
    'san-sebastian' => array('San Sebastián', 400, 530, 'b', 140, array(548)),
    'madrid' => array('Madrid', 290, 622, 'l', 140, array(541, 530, 728, 546)),
    'valencia' => array('Valencia', 430, 682, 'r', 140, array(532, 539)),
    'barcelona' => array('Barcelona', 500, 612, 'r', 140, array(529, 540)),
    'sevilla' => array('Sevilla', 200, 712, 'l', 140, array(536, 543)),
    'malaga' => array('Málaga', 290, 740, 'r', 140, array(535)),
    'hamburg' => array('Hamburg', 790, 130, 'l', 78, array(175, 186)),
    'bremen' => array('Bremen', 720, 200, 'l', 78, array(162)),
    'dortmund' => array('Dortmund', 720, 264, 'l', 78, array(165)),
    'koln' => array('Köln', 720, 326, 'l', 78, array(192)),
    'frankfurt' => array('Frankfurt', 800, 326, 'a', 78, array(169)),
    'stuttgart' => array('Stuttgart', 852, 378, 'b', 78, array(172)),
    'munchen' => array('München', 944, 378, 'r', 78, array(157)),
    'berlin' => array('Berlin', 944, 180, 'r', 78, array(182)),
    'leipzig' => array('Leipzig', 944, 280, 'r', 78, array(173)),
    'torino' => array('Torino', 770, 476, 'l', 135, array(496, 503)),
    'milano' => array('Milano', 868, 476, 'a', 135, array(489, 505)),
    'venezia' => array('Venezia', 984, 476, 'r', 135, array(517)),
    'genova' => array('Genova', 820, 526, 'l', 135, array(495)),
    'bologna' => array('Bologna', 930, 538, 'r', 135, array(500)),
    'firenze' => array('Firenze', 930, 602, 'r', 135, array(502)),
    'roma' => array('Roma', 930, 672, 'l', 135, array(487, 497)),
    'napoli' => array('Napoli', 1000, 740, 'l', 135, array(492)),
);

const S147_TRACKS = array(
    39 => array('newcastle leeds manchester liverpool', 'manchester birmingham london brighton'),
    61 => array('lille paris lyon marseille nice', 'rennes paris strasbourg'),
    140 => array('la-coruna bilbao san-sebastian', 'bilbao madrid sevilla', 'madrid valencia barcelona', 'madrid malaga'),
    78 => array('hamburg bremen dortmund koln frankfurt stuttgart munchen', 'hamburg berlin leipzig munchen'),
    135 => array('torino milano venezia', 'torino genova', 'milano bologna firenze roma napoli'),
);

function s147_line_class(int $league): string
{
    return 's147-stripe-' . (S147_LINES[$league] ?? 0);
}

function s147_bullet(int $league): string
{
    $n = S147_LINES[$league] ?? 0;
    return $n ? '<i class="s147-bullet" aria-hidden="true">' . ($n > 5 ? 'C' . ($n - 5) : $n) . '</i>' : '';
}

function s147_track(array $points): string
{
    $d = 'M' . $points[0][0] . ' ' . $points[0][1];
    for ($i = 1; $i < count($points); $i++) {
        [$x, $y] = $points[$i - 1];
        [$u, $v] = $points[$i];
        $cut = min(abs($u - $x), abs($v - $y));
        $d .= 'L' . ($x + $cut * ($u <=> $x)) . ' ' . ($y + $cut * ($v <=> $y)) . 'L' . $u . ' ' . $v;
    }
    return $d;
}

function s147_map(array $tables): string
{
    $clubs = $lead = array();
    foreach ($tables as $id => $t) {
        foreach ($t['items'][0]['rows'] ?? array() as $i => $r) {
            foreach (S147_STATIONS as $key => $s) {
                if (in_array((int) $r['team']['id'], $s[5], true)) {
                    $clubs[$key][] = (int) $r['rk'] . '. ' . $r['team']['name'];
                    $lead[$id] = $i === 0 ? $key : ($lead[$id] ?? '');
                }
            }
        }
    }
    $spot = fn (string $key) => array_slice(S147_STATIONS[$key], 1, 2);
    $through = array_values(array_filter(array_map(fn ($id) => $lead[$id] ?? '', array(140, 61, 39, 78, 135))));
    $tracks = $stops = '';
    if (count($through) > 2) {
        $tracks .= '<path class="s147-map-through" d="' . s147_track(array_map($spot, $through)) . '"/>';
    }
    foreach (S147_TRACKS as $id => $paths) {
        $tracks .= '<g class="s147-map-line ' . s147_line_class($id) . '" data-track="' . $id . '">';
        foreach ($paths as $path) {
            $tracks .= '<path d="' . s147_track(array_map($spot, explode(' ', $path))) . '"/>';
        }
        $tracks .= '</g>';
    }
    foreach (S147_STATIONS as $key => $s) {
        $hub = in_array($key, $through, true);
        [$dx, $dy, $anchor] = array('r' => array(21, 7, 'start'), 'l' => array(-21, 7, 'end'), 'a' => array(0, -22, 'middle'), 'b' => array(0, 35, 'middle'))[$s[3]];
        $stops .= '<g class="s147-map-stop ' . s147_line_class($s[4]) . ($hub ? ' s147-map-hub' : '') . (isset($clubs[$key]) ? '' : ' s147-map-shut') . '" data-track="' . $s[4] . '"><title>' . esc_html($s[0] . (isset($clubs[$key]) ? ': ' . implode(', ', $clubs[$key]) : ': mùa này không có đội')) . '</title><circle cx="' . $s[1] . '" cy="' . $s[2] . '" r="' . ($hub ? 15 : 9) . '"/><text x="' . ($s[1] + $dx) . '" y="' . ($s[2] + $dy) . '" text-anchor="' . $anchor . '">' . esc_html($s[0]) . '</text></g>';
    }
    return '<svg class="s147-map" viewBox="84 18 992 756" role="img" aria-label="Sơ đồ tàu nối các thành phố có đội ở năm giải lớn châu Âu">' . $tracks . $stops . '</svg>';
}

function s147_stop(array $e): string
{
    $num = s147_event_score($e, '-');
    $side = fn (array $t) => '<span class="s147-stop-team' . ($t['win'] ? ' s147-stop-won' : '') . '">' . s147_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span></span>';
    return s147_event_open($e, 's147-stop')
        . '<span class="s147-stop-top"><b>' . esc_html($num === '-' ? s147_time('H:i', $e['ts']) : $num) . '</b><small>' . esc_html($e['state'] === 'live' ? $e['label'] : s147_weekday(s147_time('Y-m-d', $e['ts']), true) . ' ' . s147_time('d/m', $e['ts'])) . '</small></span>'
        . '<i class="s147-stop-dot"></i>'
        . $side($e['home']) . $side($e['away'])
        . s147_event_close($e);
}

function s147_ui_event(array $e): string
{
    $num = s147_event_score($e, '-');
    $side = fn (array $t, string $where) => '<span class="s147-leg-side s147-leg-' . $where . ($t['win'] ? ' s147-leg-won' : '') . '"><span>' . esc_html($t['name']) . '</span>' . s147_logo($t, 32) . '</span>';
    return s147_event_open($e, 's147-leg ' . s147_line_class((int) $e['league']['id']))
        . $side($e['home'], 'from')
        . '<span class="s147-leg-train"><b>' . esc_html($num === '-' ? s147_time('H:i', $e['ts']) : $num) . '</b></span>'
        . $side($e['away'], 'to')
        . '<small>' . esc_html($e['state'] === 'ns' ? s147_time('d/m', $e['ts']) : trim($e['label'] . ($e['note'] !== '' ? ' (' . $e['note'] . ')' : ''))) . '</small>'
        . s147_event_close($e);
}

function s147_ui_post(array $p): string
{
    return '<article class="s147-halt"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><span><i>' . esc_html($p['cat']) . ', </i><time datetime="' . esc_attr(s147_time('c', $p['ts'])) . '">' . esc_html(s147_time('d/m/Y', $p['ts'])) . '</time></span></a></article>';
}

function s147_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s147-nameboard">' . s147_crumbs() . '<h1><span>' . esc_html($title) . '</span></h1>' . ($lead !== '' ? '<p>' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s147_group_head(array $group): string
{
    $l = $group['league'];
    $name = esc_html($l['name']);
    return '<header class="s147-lineboard ' . s147_line_class((int) $l['id']) . '">' . (s147_bullet((int) $l['id']) ?: s147_league_mark($l)) . '<h3>' . ($l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . $name . '</a>' : $name) . '</h3><span>' . esc_html($l['country']) . '</span></header>';
}
