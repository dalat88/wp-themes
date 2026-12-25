<?php
defined('ABSPATH') || exit;

add_filter('nch_member_look', fn ($look) => array_merge($look, array_intersect_key(nch_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => nch_logo())));

add_filter('nchc_chat_rooms', function () {
    $rooms = array();
    foreach (NCH_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('nchc_chat_page', fn () => nch_url('stream'));
add_filter('nch_member_page', fn ($on) => $on || in_array(nch_view(), array('stream', 'account'), true));
add_filter('nchc_avatar_team_url', fn ($url, $id) => NCH_Media::url('teams', (int) $id), 10, 2);
add_filter('nchc_account_crumbs', fn () => nch_breadcrumbs(array(array('Tài khoản'))));

function nch_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(NCH_SPORTS[$sport]) ? $sport : 'football');
}

function nch_controller_account(): array
{
    return array(
        'data' => nchc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => nchc_account_url(),
        'noindex' => true,
    );
}
