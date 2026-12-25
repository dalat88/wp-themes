<?php
defined('ABSPATH') || exit;

add_filter('svts_member_look', static fn ($look) => array_merge($look, [
    'brand' => '#008457', 'header' => '#0c1626', 'accent' => '#f59e0b', 'text' => '#0d1421', 'logo_text' => SVTS_SITE['brand'], 'logo_file' => 'img/logo.webp',
    'logo' => '<a href="' . esc_url(home_url('/')) . '">' . svts_brand_logo() . '</a>',
]));

function svts_chat_room(string $sport): string {
    return 'live-' . (isset(SVTS_SPORT_LABELS[$sport]) ? $sport : 'football');
}

add_filter('svtsc_chat_rooms', static function () {
    $rooms = [];
    foreach (SVTS_SPORT_LABELS as $sport => $label) {
        $rooms[svts_chat_room($sport)] = $label;
    }
    return $rooms;
});
add_filter('svtsc_chat_page', static fn () => svts_url('streams'));
add_filter('svts_member_page', static fn ($on) => $on || in_array(svts_route(), ['streams', 'stream'], true));
