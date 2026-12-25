<?php
defined('ABSPATH') || exit;

add_filter('kztg_member_look', fn ($look) => array_merge($look, array_intersect_key(kztg_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => kztg_logo())));

add_filter('kztgc_chat_rooms', function () {
    $rooms = array();
    foreach (KZTG_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('kztgc_chat_page', fn () => kztg_url('stream'));
add_filter('kztg_member_page', fn ($on) => $on || in_array(kztg_view(), array('stream', 'account'), true));
add_filter('kztgc_avatar_team_url', fn ($url, $id) => KZTG_Media::url('teams', (int) $id), 10, 2);
add_filter('kztgc_account_crumbs', fn () => kztg_breadcrumbs(array(array('Tài khoản'))));

function kztg_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KZTG_SPORTS[$sport]) ? $sport : 'football');
}

function kztg_controller_account(): array
{
    return array(
        'data' => kztgc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => kztgc_account_url(),
        'noindex' => true,
    );
}
