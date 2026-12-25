<?php
defined('ABSPATH') || exit;

add_filter('kna_member_look', fn ($look) => array_merge($look, array_intersect_key(kna_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => kna_logo())));

add_filter('knac_chat_rooms', function () {
    $rooms = array();
    foreach (KNA_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('knac_chat_page', fn () => kna_url('stream'));
add_filter('kna_member_page', fn ($on) => $on || in_array(kna_view(), array('stream', 'account'), true));
add_filter('knac_avatar_team_url', fn ($url, $id) => KNA_Media::url('teams', (int) $id), 10, 2);
add_filter('knac_account_crumbs', fn () => kna_breadcrumbs(array(array('Tài khoản'))));

function kna_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KNA_SPORTS[$sport]) ? $sport : 'football');
}

function kna_controller_account(): array
{
    return array(
        'data' => knac_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => knac_account_url(),
        'noindex' => true,
    );
}
