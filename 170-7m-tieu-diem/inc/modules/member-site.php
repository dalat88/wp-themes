<?php
defined('ABSPATH') || exit;

add_filter('svtd_member_look', static fn ($look) => array_merge($look, [
    'brand' => '#008457', 'header' => '#0c1626', 'accent' => '#f59e0b', 'text' => '#0d1421', 'logo_text' => SVTD_SITE['brand'], 'logo_file' => 'img/logo.webp',
    'logo' => '<a href="' . esc_url(home_url('/')) . '">' . svtd_brand_logo() . '</a>',
]));

function svtd_chat_room(string $sport): string {
    return 'live-' . (isset(SVTD_SPORT_LABELS[$sport]) ? $sport : 'football');
}

add_filter('svtdc_chat_rooms', static function () {
    $rooms = [];
    foreach (SVTD_SPORT_LABELS as $sport => $label) {
        $rooms[svtd_chat_room($sport)] = $label;
    }
    return $rooms;
});
add_filter('svtdc_chat_page', static fn () => svtd_url('streams'));
add_filter('svtd_member_page', static fn ($on) => $on || in_array(svtd_route(), ['streams', 'stream'], true));
