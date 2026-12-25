<?php
defined('ABSPATH') || exit;

add_filter('skra_member_look', fn ($look) => array_merge($look, array_intersect_key(skra_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => skra_logo())));

add_filter('skrac_chat_rooms', function () {
    $rooms = array();
    foreach (SKRA_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('skrac_chat_page', fn () => skra_url('stream'));
add_filter('skra_member_page', fn ($on) => $on || in_array(skra_view(), array('stream', 'account'), true));
add_filter('skrac_avatar_team_url', fn ($url, $id) => SKRA_Media::url('teams', (int) $id), 10, 2);
add_filter('skrac_account_crumbs', fn () => skra_breadcrumbs(array(array('Tài khoản'))));

function skra_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(SKRA_SPORTS[$sport]) ? $sport : 'football');
}

function skra_controller_account(): array
{
    return array(
        'data' => skrac_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => skrac_account_url(),
        'noindex' => true,
    );
}
