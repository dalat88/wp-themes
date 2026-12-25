<?php
defined('ABSPATH') || exit;

add_filter('gotv_member_look', fn ($look) => array_merge($look, array_intersect_key(gotv_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => gotv_logo())));

add_filter('gotvc_chat_rooms', function () {
    $rooms = array();
    foreach (GOTV_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('gotvc_chat_page', fn () => gotv_url('stream'));
add_filter('gotv_member_page', fn ($on) => $on || in_array(gotv_view(), array('stream', 'account'), true));
add_filter('gotvc_avatar_team_url', fn ($url, $id) => GOTV_Media::url('teams', (int) $id), 10, 2);
add_filter('gotvc_account_crumbs', fn () => gotv_breadcrumbs(array(array('Tài khoản'))));

function gotv_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(GOTV_SPORTS[$sport]) ? $sport : 'football');
}

function gotv_controller_account(): array
{
    return array(
        'data' => gotvc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => gotvc_account_url(),
        'noindex' => true,
    );
}
