<?php
defined('ABSPATH') || exit;

add_filter('kzna_member_look', fn ($look) => array_merge($look, array_intersect_key(kzna_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => kzna_logo())));

add_filter('kznac_chat_rooms', function () {
    $rooms = array();
    foreach (KZNA_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('kznac_chat_page', fn () => kzna_url('stream'));
add_filter('kzna_member_page', fn ($on) => $on || in_array(kzna_view(), array('stream', 'account'), true));
add_filter('kznac_avatar_team_url', fn ($url, $id) => KZNA_Media::url('teams', (int) $id), 10, 2);
add_filter('kznac_account_crumbs', fn () => kzna_breadcrumbs(array(array('Tài khoản'))));

function kzna_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KZNA_SPORTS[$sport]) ? $sport : 'football');
}

function kzna_controller_account(): array
{
    return array(
        'data' => kznac_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => kznac_account_url(),
        'noindex' => true,
    );
}
