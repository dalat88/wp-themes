<?php
defined('ABSPATH') || exit;

add_filter('kzho_member_look', fn ($look) => array_merge($look, array_intersect_key(kzho_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => kzho_logo())));

add_filter('kzhoc_chat_rooms', function () {
    $rooms = array();
    foreach (KZHO_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('kzhoc_chat_page', fn () => kzho_url('stream'));
add_filter('kzho_member_page', fn ($on) => $on || in_array(kzho_view(), array('stream', 'account'), true));
add_filter('kzhoc_avatar_team_url', fn ($url, $id) => KZHO_Media::url('teams', (int) $id), 10, 2);
add_filter('kzhoc_account_crumbs', fn () => kzho_breadcrumbs(array(array('Tài khoản'))));

function kzho_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KZHO_SPORTS[$sport]) ? $sport : 'football');
}

function kzho_controller_account(): array
{
    return array(
        'data' => kzhoc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => kzhoc_account_url(),
        'noindex' => true,
    );
}
