<?php
defined('ABSPATH') || exit;

add_filter('tln_member_look', fn ($look) => array_merge($look, array_intersect_key(tln_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => tln_logo())));

add_filter('tlnc_chat_rooms', function () {
    $rooms = array();
    foreach (TLN_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('tlnc_chat_page', fn () => tln_url('stream'));
add_filter('tln_member_page', fn ($on) => $on || in_array(tln_view(), array('stream', 'account'), true));
add_filter('tlnc_avatar_team_url', fn ($url, $id) => TLN_Media::url('teams', (int) $id), 10, 2);
add_filter('tlnc_account_crumbs', fn () => tln_breadcrumbs(array(array('Tài khoản'))));

function tln_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(TLN_SPORTS[$sport]) ? $sport : 'football');
}

function tln_controller_account(): array
{
    return array(
        'data' => tlnc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => tlnc_account_url(),
        'noindex' => true,
    );
}
