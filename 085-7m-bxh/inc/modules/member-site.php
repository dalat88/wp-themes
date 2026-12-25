<?php
defined('ABSPATH') || exit;

add_filter('svbx_member_look', static fn ($look) => array_merge($look, [
    'brand' => '#008457', 'header' => '#0c1626', 'accent' => '#f59e0b', 'text' => '#0d1421', 'logo_text' => SVBX_SITE['brand'], 'logo_file' => 'img/logo.webp',
    'logo' => '<a href="' . esc_url(home_url('/')) . '">' . svbx_brand_logo() . '</a>',
]));

function svbx_chat_room(string $sport): string {
    return 'live-' . (isset(SVBX_SPORT_LABELS[$sport]) ? $sport : 'football');
}

add_filter('svbxc_chat_rooms', static function () {
    $rooms = [];
    foreach (SVBX_SPORT_LABELS as $sport => $label) {
        $rooms[svbx_chat_room($sport)] = $label;
    }
    return $rooms;
});
add_filter('svbxc_chat_page', static fn () => svbx_url('streams'));
add_filter('svbx_member_page', static fn ($on) => $on || in_array(svbx_route(), ['streams', 'stream'], true));
