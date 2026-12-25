<?php
defined('ABSPATH') || exit;

add_filter('gost_member_look', fn ($look) => array_merge($look, array_intersect_key(gost_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => gost_logo())));

add_filter('gostc_chat_rooms', function () {
    $rooms = array();
    foreach (GOST_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('gostc_chat_page', fn () => gost_url('stream'));
add_filter('gost_member_page', fn ($on) => $on || in_array(gost_view(), array('stream', 'account'), true));
add_filter('gostc_avatar_team_url', fn ($url, $id) => GOST_Media::url('teams', (int) $id), 10, 2);
add_filter('gostc_account_crumbs', fn () => gost_breadcrumbs(array(array('Tài khoản'))));

function gost_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(GOST_SPORTS[$sport]) ? $sport : 'football');
}

function gost_controller_account(): array
{
    return array(
        'data' => gostc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => gostc_account_url(),
        'noindex' => true,
    );
}
