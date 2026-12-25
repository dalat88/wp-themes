<?php
defined('ABSPATH') || exit;

add_filter('skli_member_look', fn ($look) => array_merge($look, array_intersect_key(skli_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => skli_logo())));

add_filter('sklic_chat_rooms', function () {
    $rooms = array();
    foreach (SKLI_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('sklic_chat_page', fn () => skli_url('stream'));
add_filter('skli_member_page', fn ($on) => $on || in_array(skli_view(), array('stream', 'account'), true));
add_filter('sklic_avatar_team_url', fn ($url, $id) => SKLI_Media::url('teams', (int) $id), 10, 2);
add_filter('sklic_account_crumbs', fn () => skli_breadcrumbs(array(array('Tài khoản'))));

function skli_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(SKLI_SPORTS[$sport]) ? $sport : 'football');
}

function skli_controller_account(): array
{
    return array(
        'data' => sklic_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => sklic_account_url(),
        'noindex' => true,
    );
}
