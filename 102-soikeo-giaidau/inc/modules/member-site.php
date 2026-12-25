<?php
defined('ABSPATH') || exit;

add_filter('skgd_member_look', fn ($look) => array_merge($look, array_intersect_key(skgd_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => skgd_logo())));

add_filter('skgdc_chat_rooms', function () {
    $rooms = array();
    foreach (SKGD_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('skgdc_chat_page', fn () => skgd_url('stream'));
add_filter('skgd_member_page', fn ($on) => $on || in_array(skgd_view(), array('stream', 'account'), true));
add_filter('skgdc_avatar_team_url', fn ($url, $id) => SKGD_Media::url('teams', (int) $id), 10, 2);
add_filter('skgdc_account_crumbs', fn () => skgd_breadcrumbs(array(array('Tài khoản'))));

function skgd_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(SKGD_SPORTS[$sport]) ? $sport : 'football');
}

function skgd_controller_account(): array
{
    return array(
        'data' => skgdc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => skgdc_account_url(),
        'noindex' => true,
    );
}
