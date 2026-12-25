<?php
defined('ABSPATH') || exit;

add_filter('knk_member_look', fn ($look) => array_merge($look, array_intersect_key(knk_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => knk_logo())));

add_filter('knkc_chat_rooms', function () {
    $rooms = array();
    foreach (KNK_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('knkc_chat_page', fn () => knk_url('stream'));
add_filter('knk_member_page', fn ($on) => $on || in_array(knk_view(), array('stream', 'account'), true));
add_filter('knkc_avatar_team_url', fn ($url, $id) => KNK_Media::url('teams', (int) $id), 10, 2);
add_filter('knkc_account_crumbs', fn () => knk_breadcrumbs(array(array('Tài khoản'))));

function knk_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KNK_SPORTS[$sport]) ? $sport : 'football');
}

function knk_controller_account(): array
{
    return array(
        'data' => knkc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => knkc_account_url(),
        'noindex' => true,
    );
}
