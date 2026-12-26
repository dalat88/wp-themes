<?php
defined('ABSPATH') || exit;

const S155_COAST = array('quang-binh', 'quang-tri', 'thua-thien-hue', 'da-nang', 'quang-nam', 'quang-ngai', 'binh-dinh', 'phu-yen', 'khanh-hoa', 'ninh-thuan');
const S155_HIGHLAND = array('kon-tum', 'gia-lai', 'dak-lak', 'dak-nong');

function s155_ui_post(array $p): string
{
    return '<article class="s155-shellpost"><a href="' . esc_url($p['url']) . '"><span class="s155-shellpost-view" aria-hidden="true"></span><span class="s155-shellpost-text"><strong>' . esc_html($p['title']) . '</strong><small>' . esc_html($p['cat']) . '<time datetime="' . esc_attr(s155_time('c', $p['ts'])) . '">' . esc_html(s155_time('d/m/Y', $p['ts'])) . '</time></small></span></a></article>';
}

function s155_band_numbers(array $board, string $key, string $region): string
{
    [$many, $digits] = S155_SIZES[$region === 'mb' ? 'mb' : 'mn'][$key];
    $html = '';
    for ($i = 0; $i < $many; $i++) {
        $n = (string) ($board['prizes'][$key][$i] ?? '');
        $html .= preg_match('/^\d+$/', $n) ? '<span>' . esc_html($n) . '</span>' : '<span class="s155-delaying" aria-label="Chưa quay">' . str_repeat('·', $digits) . '</span>';
    }
    return $html;
}

function s155_ui_board(array $draw): string
{
    $region = $draw['region'];
    $names = array('g1' => 'Nhất', 'g2' => 'Nhì', 'g3' => 'Ba', 'g4' => 'Tư', 'g5' => 'Năm', 'g6' => 'Sáu', 'g7' => 'Bảy', 'g8' => 'Tám');
    $html = '';
    foreach ($draw['boards'] as $b) {
        $rest = '';
        foreach (array_slice(array_keys(S155_SIZES[$region === 'mb' ? 'mb' : 'mn']), 1) as $key) {
            $rest .= '<div class="s155-ribbon-' . $key . '"><dt><span class="s155-sr">Giải </span>' . $names[$key] . '</dt><dd>' . s155_band_numbers($b, $key, $region) . '</dd></div>';
        }
        $html .= '<article class="s155-ribbon"><div class="s155-ribbon-top"><h3>' . s155_lot_place_link((string) $b['id'], esc_html($b['name'])) . '</h3><p><small>Giải đặc biệt</small><b>' . s155_band_numbers($b, 'db', $region) . '</b></p></div><dl>' . $rest . '</dl></article>';
    }
    return '<div class="s155-bands' . ($region === 'mb' ? ' s155-bands-north' : '') . '">' . $html . '</div>';
}

function s155_heat(array $count, string $word = 'lần'): string
{
    $max = max(1, max($count ?: array(1)));
    $html = '';
    foreach ($count as $n => $k) {
        $html .= '<li class="s155-pebble-' . (int) ceil(6 * $k / $max) . '"><b>' . esc_html((string) $n) . '</b><span>' . (int) $k . '<span class="s155-sr"> ' . esc_html($word) . '</span></span></li>';
    }
    return '<ol class="s155-pebbles">' . $html . '</ol>';
}

function s155_coast(): string
{
    $places = s155_lot_places()['mt'] ?? array();
    $today = (int) s155_time('N');
    $node = function (string $id) use ($places, $today): string {
        $days = array_unique($places[$id]['days'] ?? array());
        sort($days);
        $text = $days ? implode(', ', array_map(fn ($n) => $n === 7 ? 'CN' : 'T' . ($n + 1), $days)) : 'chưa rõ';
        return '<li' . (in_array($today, $days, true) ? ' class="s155-coast-now"' : '') . '>' . s155_lot_place_link($id, '<b>' . esc_html(s155_place($id)) . '</b><small>' . esc_html($text) . '</small>') . '</li>';
    };
    return '<div class="s155-coast"><svg viewBox="0 0 1000 120" preserveAspectRatio="none" aria-hidden="true"><path d="M0 40C120 0 210 20 330 62s210 60 340 22 210-60 330-34"/></svg><ol class="s155-coast-sea">' . implode('', array_map($node, S155_COAST)) . '</ol><h3>Trên cao nguyên</h3><ol class="s155-coast-high">' . implode('', array_map($node, S155_HIGHLAND)) . '</ol></div>';
}

// Prioritize the local typefaces used in the first viewport on this homepage.
add_action('wp_head', static function () {
    if (!is_front_page()) {
        return;
    }
    $fonts = array(
        'quicksand-latin.woff2',
        'signika-latin.woff2',
        'signika-vietnamese.woff2',
        'quicksand-vietnamese.woff2',
    );
    foreach ($fonts as $font) {
        $url = get_stylesheet_directory_uri() . '/assets/fonts/' . $font;
        echo '<link rel="preload" as="font" type="font/woff2" crossorigin href="' . esc_url($url) . '">' . "\n";
    }
}, 0);
