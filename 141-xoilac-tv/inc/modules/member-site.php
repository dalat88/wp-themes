<?php
defined('ABSPATH') || exit;

add_filter('xlt_member_look', fn ($look) => array_merge($look, array_intersect_key(xlt_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => xlt_logo())));

add_filter('xltc_chat_rooms', function () {
    $rooms = array();
    foreach (XLT_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('xltc_chat_page', fn () => xlt_url('stream'));
add_filter('xlt_member_page', fn ($on) => $on || in_array(xlt_view(), array('stream', 'account'), true));
add_filter('xltc_avatar_team_url', fn ($url, $id) => XLT_Media::url('teams', (int) $id), 10, 2);
add_filter('xltc_account_crumbs', fn () => xlt_breadcrumbs(array(array('Tài khoản'))));

function xlt_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(XLT_SPORTS[$sport]) ? $sport : 'football');
}

function xlt_controller_account(): array
{
    return array(
        'data' => xltc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => xltc_account_url(),
        'noindex' => true,
    );
}
