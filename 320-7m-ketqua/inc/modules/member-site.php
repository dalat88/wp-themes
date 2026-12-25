<?php
defined('ABSPATH') || exit;

add_filter('svkq_member_look', static fn ($look) => array_merge($look, [
    'brand' => '#008457', 'header' => '#0c1626', 'accent' => '#f59e0b', 'text' => '#0d1421', 'logo_text' => SVKQ_SITE['brand'], 'logo_file' => 'img/logo.webp',
    'logo' => '<a href="' . esc_url(home_url('/')) . '">' . svkq_brand_logo() . '</a>',
]));

function svkq_chat_room(string $sport): string {
    return 'live-' . (isset(SVKQ_SPORT_LABELS[$sport]) ? $sport : 'football');
}

add_filter('svkqc_chat_rooms', static function () {
    $rooms = [];
    foreach (SVKQ_SPORT_LABELS as $sport => $label) {
        $rooms[svkq_chat_room($sport)] = $label;
    }
    return $rooms;
});
add_filter('svkqc_chat_page', static fn () => svkq_url('streams'));
add_filter('svkq_member_page', static fn ($on) => $on || in_array(svkq_route(), ['streams', 'stream'], true));
