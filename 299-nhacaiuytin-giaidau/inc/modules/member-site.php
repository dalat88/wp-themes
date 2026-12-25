<?php
defined('ABSPATH') || exit;

add_filter('utgd_member_look', fn ($look) => array_merge($look, array_intersect_key(utgd_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => utgd_logo())));

add_filter('utgdc_chat_rooms', function () {
    $rooms = array();
    foreach (UTGD_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('utgdc_chat_page', fn () => utgd_url('stream'));
add_filter('utgd_member_page', fn ($on) => $on || in_array(utgd_view(), array('stream', 'account'), true));
add_filter('utgdc_avatar_team_url', fn ($url, $id) => UTGD_Media::url('teams', (int) $id), 10, 2);
add_filter('utgdc_account_crumbs', fn () => utgd_breadcrumbs(array(array('Tài khoản'))));

function utgd_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(UTGD_SPORTS[$sport]) ? $sport : 'football');
}

function utgd_controller_account(): array
{
    return array(
        'data' => utgdc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => utgdc_account_url(),
        'noindex' => true,
    );
}
