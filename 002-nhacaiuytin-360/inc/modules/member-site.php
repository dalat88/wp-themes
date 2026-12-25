<?php
defined('ABSPATH') || exit;

add_filter('utts_member_look', fn ($look) => array_merge($look, array_intersect_key(utts_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => utts_logo())));

add_filter('uttsc_chat_rooms', function () {
    $rooms = array();
    foreach (UTTS_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('uttsc_chat_page', fn () => utts_url('stream'));
add_filter('utts_member_page', fn ($on) => $on || in_array(utts_view(), array('stream', 'account'), true));
add_filter('uttsc_avatar_team_url', fn ($url, $id) => UTTS_Media::url('teams', (int) $id), 10, 2);
add_filter('uttsc_account_crumbs', fn () => utts_breadcrumbs(array(array('Tài khoản'))));

function utts_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(UTTS_SPORTS[$sport]) ? $sport : 'football');
}

function utts_controller_account(): array
{
    return array(
        'data' => uttsc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => uttsc_account_url(),
        'noindex' => true,
    );
}
