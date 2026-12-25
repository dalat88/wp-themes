<?php
defined('ABSPATH') || exit;

add_filter('knt_member_look', fn ($look) => array_merge($look, array_intersect_key(knt_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => knt_logo())));

add_filter('kntc_chat_rooms', function () {
    $rooms = array();
    foreach (KNT_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('kntc_chat_page', fn () => knt_url('stream'));
add_filter('knt_member_page', fn ($on) => $on || in_array(knt_view(), array('stream', 'account'), true));
add_filter('kntc_avatar_team_url', fn ($url, $id) => KNT_Media::url('teams', (int) $id), 10, 2);
add_filter('kntc_account_crumbs', fn () => knt_breadcrumbs(array(array('Tài khoản'))));

function knt_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KNT_SPORTS[$sport]) ? $sport : 'football');
}

function knt_controller_account(): array
{
    return array(
        'data' => kntc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => kntc_account_url(),
        'noindex' => true,
    );
}
