<?php
defined('ABSPATH') || exit;

add_filter('skdc_member_look', fn ($look) => array_merge($look, array_intersect_key(skdc_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => skdc_logo())));

add_filter('skdcc_chat_rooms', function () {
    $rooms = array();
    foreach (SKDC_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('skdcc_chat_page', fn () => skdc_url('stream'));
add_filter('skdc_member_page', fn ($on) => $on || in_array(skdc_view(), array('stream', 'account'), true));
add_filter('skdcc_avatar_team_url', fn ($url, $id) => SKDC_Media::url('teams', (int) $id), 10, 2);
add_filter('skdcc_account_crumbs', fn () => skdc_breadcrumbs(array(array('Tài khoản'))));

function skdc_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(SKDC_SPORTS[$sport]) ? $sport : 'football');
}

function skdc_controller_account(): array
{
    return array(
        'data' => skdcc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => skdcc_account_url(),
        'noindex' => true,
    );
}
