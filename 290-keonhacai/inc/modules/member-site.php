<?php
defined('ABSPATH') || exit;

add_filter('knc_member_look', fn ($look) => array_merge($look, array_intersect_key(knc_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => knc_logo())));

add_filter('kncc_chat_rooms', function () {
    $rooms = array();
    foreach (KNC_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('kncc_chat_page', fn () => knc_url('stream'));
add_filter('knc_member_page', fn ($on) => $on || in_array(knc_view(), array('stream', 'account'), true));
add_filter('kncc_avatar_team_url', fn ($url, $id) => KNC_Media::url('teams', (int) $id), 10, 2);
add_filter('kncc_account_crumbs', fn () => knc_breadcrumbs(array(array('Tài khoản'))));

function knc_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KNC_SPORTS[$sport]) ? $sport : 'football');
}

function knc_controller_account(): array
{
    return array(
        'data' => kncc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => kncc_account_url(),
        'noindex' => true,
    );
}
