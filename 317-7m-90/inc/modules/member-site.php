<?php
defined('ABSPATH') || exit;

add_filter('svnt_member_look', static fn ($look) => array_merge($look, [
    'brand' => '#008457', 'header' => '#0c1626', 'accent' => '#f59e0b', 'text' => '#0d1421', 'logo_text' => SVNT_SITE['brand'], 'logo_file' => 'img/logo.webp',
    'logo' => '<a href="' . esc_url(home_url('/')) . '">' . svnt_brand_logo() . '</a>',
]));

function svnt_chat_room(string $sport): string {
    return 'live-' . (isset(SVNT_SPORT_LABELS[$sport]) ? $sport : 'football');
}

add_filter('svntc_chat_rooms', static function () {
    $rooms = [];
    foreach (SVNT_SPORT_LABELS as $sport => $label) {
        $rooms[svnt_chat_room($sport)] = $label;
    }
    return $rooms;
});
add_filter('svntc_chat_page', static fn () => svnt_url('streams'));
add_filter('svnt_member_page', static fn ($on) => $on || in_array(svnt_route(), ['streams', 'stream'], true));
