<?php
defined('ABSPATH') || exit;

add_filter('xlc_member_look', fn ($look) => array_merge($look, array_intersect_key(xlc_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => xlc_logo())));

add_filter('xlcc_chat_rooms', function () {
    $rooms = array();
    foreach (XLC_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('xlcc_chat_page', fn () => xlc_url('stream'));
add_filter('xlc_member_page', fn ($on) => $on || in_array(xlc_view(), array('stream', 'account'), true));
add_filter('xlcc_avatar_team_url', fn ($url, $id) => XLC_Media::url('teams', (int) $id), 10, 2);
add_filter('xlcc_account_crumbs', fn () => xlc_breadcrumbs(array(array('Tài khoản'))));

function xlc_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(XLC_SPORTS[$sport]) ? $sport : 'football');
}

function xlc_controller_account(): array
{
    return array(
        'data' => xlcc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => xlcc_account_url(),
        'noindex' => true,
    );
}
