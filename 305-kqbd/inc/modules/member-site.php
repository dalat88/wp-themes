<?php
defined('ABSPATH') || exit;

add_filter('kqb_member_look', fn ($look) => array_merge($look, array_intersect_key(kqb_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => kqb_logo())));

add_filter('kqbc_chat_rooms', function () {
    $rooms = array();
    foreach (KQB_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('kqbc_chat_page', fn () => kqb_url('stream'));
add_filter('kqb_member_page', fn ($on) => $on || in_array(kqb_view(), array('stream', 'account'), true));
add_filter('kqbc_avatar_team_url', fn ($url, $id) => KQB_Media::url('teams', (int) $id), 10, 2);
add_filter('kqbc_account_crumbs', fn () => kqb_breadcrumbs(array(array('Tài khoản'))));

function kqb_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KQB_SPORTS[$sport]) ? $sport : 'football');
}

function kqb_controller_account(): array
{
    return array(
        'data' => kqbc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => kqbc_account_url(),
        'noindex' => true,
    );
}
