<?php
defined('ABSPATH') || exit;

add_filter('svst_member_look', static fn ($look) => array_merge($look, [
    'brand' => '#008457', 'header' => '#0c1626', 'accent' => '#f59e0b', 'text' => '#0d1421', 'logo_text' => SVST_SITE['brand'], 'logo_file' => 'img/logo.webp',
    'logo' => '<a href="' . esc_url(home_url('/')) . '">' . svst_brand_logo() . '</a>',
]));

function svst_chat_room(string $sport): string {
    return 'live-' . (isset(SVST_SPORT_LABELS[$sport]) ? $sport : 'football');
}

add_filter('svstc_chat_rooms', static function () {
    $rooms = [];
    foreach (SVST_SPORT_LABELS as $sport => $label) {
        $rooms[svst_chat_room($sport)] = $label;
    }
    return $rooms;
});
add_filter('svstc_chat_page', static fn () => svst_url('streams'));
add_filter('svst_member_page', static fn ($on) => $on || in_array(svst_route(), ['streams', 'stream'], true));
