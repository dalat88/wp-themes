<?php
defined('ABSPATH') || exit;

add_filter('kbl_member_look', fn ($look) => array_merge($look, array_intersect_key(kbl_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => kbl_logo())));

add_filter('kblc_chat_rooms', function () {
    $rooms = array();
    foreach (KBL_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('kblc_chat_page', fn () => kbl_url('stream'));
add_filter('kbl_member_page', fn ($on) => $on || in_array(kbl_view(), array('stream', 'account'), true));
add_filter('kblc_avatar_team_url', fn ($url, $id) => KBL_Media::url('teams', (int) $id), 10, 2);
add_filter('kblc_account_crumbs', fn () => kbl_breadcrumbs(array(array('Tài khoản'))));

function kbl_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KBL_SPORTS[$sport]) ? $sport : 'football');
}

function kbl_controller_account(): array
{
    return array(
        'data' => kblc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => kblc_account_url(),
        'noindex' => true,
    );
}
