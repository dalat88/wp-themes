<?php
defined('ABSPATH') || exit;

add_filter('svat_member_look', static fn ($look) => array_merge($look, [
    'brand' => '#008457', 'header' => '#0c1626', 'accent' => '#f59e0b', 'text' => '#0d1421', 'logo_text' => SVAT_SITE['brand'], 'logo_file' => 'img/logo.webp',
    'logo' => '<a href="' . esc_url(home_url('/')) . '">' . svat_brand_logo() . '</a>',
]));

function svat_chat_room(string $sport): string {
    return 'live-' . (isset(SVAT_SPORT_LABELS[$sport]) ? $sport : 'football');
}

add_filter('svatc_chat_rooms', static function () {
    $rooms = [];
    foreach (SVAT_SPORT_LABELS as $sport => $label) {
        $rooms[svat_chat_room($sport)] = $label;
    }
    return $rooms;
});
add_filter('svatc_chat_page', static fn () => svat_url('streams'));
add_filter('svat_member_page', static fn ($on) => $on || in_array(svat_route(), ['streams', 'stream'], true));
