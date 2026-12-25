<?php
defined('ABSPATH') || exit;

add_filter('ps_member_look', fn ($look) => array_merge($look, array_intersect_key(ps_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => ps_logo())));

add_filter('psc_chat_rooms', function () {
    $rooms = array();
    foreach (PS_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('psc_chat_page', fn () => ps_url('stream'));
add_filter('ps_member_page', fn ($on) => $on || in_array(ps_view(), array('stream', 'account'), true));
add_filter('psc_avatar_team_url', fn ($url, $id) => PS_Media::url('teams', (int) $id), 10, 2);
add_filter('psc_account_crumbs', fn () => ps_breadcrumbs(array(array('Tài khoản'))));

function ps_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(PS_SPORTS[$sport]) ? $sport : 'football');
}

function ps_controller_account(): array
{
    return array(
        'data' => psc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => psc_account_url(),
        'noindex' => true,
    );
}
