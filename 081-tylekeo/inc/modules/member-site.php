<?php
defined('ABSPATH') || exit;

add_filter('tlk_member_look', fn ($look) => array_merge($look, array_intersect_key(tlk_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => tlk_logo())));

add_filter('tlkc_chat_rooms', function () {
    $rooms = array();
    foreach (TLK_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('tlkc_chat_page', fn () => tlk_url('stream'));
add_filter('tlk_member_page', fn ($on) => $on || in_array(tlk_view(), array('stream', 'account'), true));
add_filter('tlkc_avatar_team_url', fn ($url, $id) => TLK_Media::url('teams', (int) $id), 10, 2);
add_filter('tlkc_account_crumbs', fn () => tlk_breadcrumbs(array(array('Tài khoản'))));

function tlk_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(TLK_SPORTS[$sport]) ? $sport : 'football');
}

function tlk_controller_account(): array
{
    return array(
        'data' => tlkc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => tlkc_account_url(),
        'noindex' => true,
    );
}
