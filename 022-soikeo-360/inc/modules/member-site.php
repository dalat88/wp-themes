<?php
defined('ABSPATH') || exit;

add_filter('skts_member_look', fn ($look) => array_merge($look, array_intersect_key(skts_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => skts_logo())));

add_filter('sktsc_chat_rooms', function () {
    $rooms = array();
    foreach (SKTS_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('sktsc_chat_page', fn () => skts_url('stream'));
add_filter('skts_member_page', fn ($on) => $on || in_array(skts_view(), array('stream', 'account'), true));
add_filter('sktsc_avatar_team_url', fn ($url, $id) => SKTS_Media::url('teams', (int) $id), 10, 2);
add_filter('sktsc_account_crumbs', fn () => skts_breadcrumbs(array(array('Tài khoản'))));

function skts_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(SKTS_SPORTS[$sport]) ? $sport : 'football');
}

function skts_controller_account(): array
{
    return array(
        'data' => sktsc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => sktsc_account_url(),
        'noindex' => true,
    );
}
