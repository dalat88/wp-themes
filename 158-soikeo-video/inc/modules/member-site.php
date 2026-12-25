<?php
defined('ABSPATH') || exit;

add_filter('skvd_member_look', fn ($look) => array_merge($look, array_intersect_key(skvd_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => skvd_logo())));

add_filter('skvdc_chat_rooms', function () {
    $rooms = array();
    foreach (SKVD_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('skvdc_chat_page', fn () => skvd_url('stream'));
add_filter('skvd_member_page', fn ($on) => $on || in_array(skvd_view(), array('stream', 'account'), true));
add_filter('skvdc_avatar_team_url', fn ($url, $id) => SKVD_Media::url('teams', (int) $id), 10, 2);
add_filter('skvdc_account_crumbs', fn () => skvd_breadcrumbs(array(array('Tài khoản'))));

function skvd_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(SKVD_SPORTS[$sport]) ? $sport : 'football');
}

function skvd_controller_account(): array
{
    return array(
        'data' => skvdc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => skvdc_account_url(),
        'noindex' => true,
    );
}
