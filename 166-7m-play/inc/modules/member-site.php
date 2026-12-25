<?php
defined('ABSPATH') || exit;

add_filter('svpl_member_look', static fn ($look) => array_merge($look, [
    'brand' => '#008457', 'header' => '#0c1626', 'accent' => '#f59e0b', 'text' => '#0d1421', 'logo_text' => SVPL_SITE['brand'], 'logo_file' => 'img/logo.webp',
    'logo' => '<a href="' . esc_url(home_url('/')) . '">' . svpl_brand_logo() . '</a>',
]));

function svpl_chat_room(string $sport): string {
    return 'live-' . (isset(SVPL_SPORT_LABELS[$sport]) ? $sport : 'football');
}

add_filter('svplc_chat_rooms', static function () {
    $rooms = [];
    foreach (SVPL_SPORT_LABELS as $sport => $label) {
        $rooms[svpl_chat_room($sport)] = $label;
    }
    return $rooms;
});
add_filter('svplc_chat_page', static fn () => svpl_url('streams'));
add_filter('svpl_member_page', static fn ($on) => $on || in_array(svpl_route(), ['streams', 'stream'], true));
