<?php
defined('ABSPATH') || exit;

add_filter('sm_member_look', static fn ($look) => array_merge($look, [
    'brand' => '#008457', 'header' => '#0c1626', 'accent' => '#f59e0b', 'text' => '#0d1421', 'logo_text' => '7M', 'logo_file' => 'img/logo.webp',
    'logo' => '<a href="' . esc_url(home_url('/')) . '">' . sm_brand_logo() . '</a>',
]));

function sm_chat_room(string $sport): string {
    return 'live-' . (isset(SM_SPORT_LABELS[$sport]) ? $sport : 'football');
}

add_filter('smc_chat_rooms', static function () {
    $rooms = [];
    foreach (SM_SPORT_LABELS as $sport => $label) {
        $rooms[sm_chat_room($sport)] = $label;
    }
    return $rooms;
});
add_filter('smc_chat_page', static fn () => sm_url('streams'));
add_filter('sm_member_page', static fn ($on) => $on || in_array(sm_route(), ['streams', 'stream'], true));
