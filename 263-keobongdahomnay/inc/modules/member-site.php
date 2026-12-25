<?php
defined('ABSPATH') || exit;

add_filter('kbh_member_look', fn ($look) => array_merge($look, array_intersect_key(kbh_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => kbh_logo())));

add_filter('kbhc_chat_rooms', function () {
    $rooms = array();
    foreach (KBH_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('kbhc_chat_page', fn () => kbh_url('stream'));
add_filter('kbh_member_page', fn ($on) => $on || in_array(kbh_view(), array('stream', 'account'), true));
add_filter('kbhc_avatar_team_url', fn ($url, $id) => KBH_Media::url('teams', (int) $id), 10, 2);
add_filter('kbhc_account_crumbs', fn () => kbh_breadcrumbs(array(array('Tài khoản'))));

function kbh_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KBH_SPORTS[$sport]) ? $sport : 'football');
}

function kbh_controller_account(): array
{
    return array(
        'data' => kbhc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => kbhc_account_url(),
        'noindex' => true,
    );
}
