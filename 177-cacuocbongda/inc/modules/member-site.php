<?php
defined('ABSPATH') || exit;

add_filter('ccb_member_look', fn ($look) => array_merge($look, array_intersect_key(ccb_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => ccb_logo())));

add_filter('ccbc_chat_rooms', function () {
    $rooms = array();
    foreach (CCB_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('ccbc_chat_page', fn () => ccb_url('stream'));
add_filter('ccb_member_page', fn ($on) => $on || in_array(ccb_view(), array('stream', 'account'), true));
add_filter('ccbc_avatar_team_url', fn ($url, $id) => CCB_Media::url('teams', (int) $id), 10, 2);
add_filter('ccbc_account_crumbs', fn () => ccb_breadcrumbs(array(array('Tài khoản'))));

function ccb_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(CCB_SPORTS[$sport]) ? $sport : 'football');
}

function ccb_controller_account(): array
{
    return array(
        'data' => ccbc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => ccbc_account_url(),
        'noindex' => true,
    );
}
