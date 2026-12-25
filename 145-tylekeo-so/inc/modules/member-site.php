<?php
defined('ABSPATH') || exit;

add_filter('tls_member_look', fn ($look) => array_merge($look, array_intersect_key(tls_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => tls_logo())));

add_filter('tlsc_chat_rooms', function () {
    $rooms = array();
    foreach (TLS_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('tlsc_chat_page', fn () => tls_url('stream'));
add_filter('tls_member_page', fn ($on) => $on || in_array(tls_view(), array('stream', 'account'), true));
add_filter('tlsc_avatar_team_url', fn ($url, $id) => TLS_Media::url('teams', (int) $id), 10, 2);
add_filter('tlsc_account_crumbs', fn () => tls_breadcrumbs(array(array('Tài khoản'))));

function tls_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(TLS_SPORTS[$sport]) ? $sport : 'football');
}

function tls_controller_account(): array
{
    return array(
        'data' => tlsc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => tlsc_account_url(),
        'noindex' => true,
    );
}
