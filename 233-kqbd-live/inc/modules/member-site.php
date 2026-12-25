<?php
defined('ABSPATH') || exit;

add_filter('kql_member_look', fn ($look) => array_merge($look, array_intersect_key(kql_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => kql_logo())));

add_filter('kqlc_chat_rooms', function () {
    $rooms = array();
    foreach (KQL_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('kqlc_chat_page', fn () => kql_url('stream'));
add_filter('kql_member_page', fn ($on) => $on || in_array(kql_view(), array('stream', 'account'), true));
add_filter('kqlc_avatar_team_url', fn ($url, $id) => KQL_Media::url('teams', (int) $id), 10, 2);
add_filter('kqlc_account_crumbs', fn () => kql_breadcrumbs(array(array('Tài khoản'))));

function kql_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KQL_SPORTS[$sport]) ? $sport : 'football');
}

function kql_controller_account(): array
{
    return array(
        'data' => kqlc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => kqlc_account_url(),
        'noindex' => true,
    );
}
