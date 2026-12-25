<?php
defined('ABSPATH') || exit;

add_filter('ncb_member_look', fn ($look) => array_merge($look, array_intersect_key(ncb_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => ncb_logo())));

add_filter('ncbc_chat_rooms', function () {
    $rooms = array();
    foreach (NCB_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('ncbc_chat_page', fn () => ncb_url('stream'));
add_filter('ncb_member_page', fn ($on) => $on || in_array(ncb_view(), array('stream', 'account'), true));
add_filter('ncbc_avatar_team_url', fn ($url, $id) => NCB_Media::url('teams', (int) $id), 10, 2);
add_filter('ncbc_account_crumbs', fn () => ncb_breadcrumbs(array(array('Tài khoản'))));

function ncb_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(NCB_SPORTS[$sport]) ? $sport : 'football');
}

function ncb_controller_account(): array
{
    return array(
        'data' => ncbc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => ncbc_account_url(),
        'noindex' => true,
    );
}
