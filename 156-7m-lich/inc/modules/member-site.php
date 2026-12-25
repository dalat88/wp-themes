<?php
defined('ABSPATH') || exit;

add_filter('svli_member_look', static fn ($look) => array_merge($look, [
    'brand' => '#008457', 'header' => '#0c1626', 'accent' => '#f59e0b', 'text' => '#0d1421', 'logo_text' => SVLI_SITE['brand'], 'logo_file' => 'img/logo.webp',
    'logo' => '<a href="' . esc_url(home_url('/')) . '">' . svli_brand_logo() . '</a>',
]));

function svli_chat_room(string $sport): string {
    return 'live-' . (isset(SVLI_SPORT_LABELS[$sport]) ? $sport : 'football');
}

add_filter('svlic_chat_rooms', static function () {
    $rooms = [];
    foreach (SVLI_SPORT_LABELS as $sport => $label) {
        $rooms[svli_chat_room($sport)] = $label;
    }
    return $rooms;
});
add_filter('svlic_chat_page', static fn () => svli_url('streams'));
add_filter('svli_member_page', static fn ($on) => $on || in_array(svli_route(), ['streams', 'stream'], true));
