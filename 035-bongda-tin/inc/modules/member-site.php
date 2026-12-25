<?php
defined('ABSPATH') || exit;

add_filter('bdtn_member_look', fn ($look) => array_merge($look, array_intersect_key(bdtn_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => bdtn_logo())));

add_filter('bdtnc_chat_rooms', function () {
    $rooms = array();
    foreach (BDTN_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('bdtnc_chat_page', fn () => bdtn_url('stream'));
add_filter('bdtn_member_page', fn ($on) => $on || in_array(bdtn_view(), array('stream', 'account'), true));
add_filter('bdtnc_avatar_team_url', fn ($url, $id) => BDTN_Media::url('teams', (int) $id), 10, 2);
add_filter('bdtnc_account_crumbs', fn () => bdtn_breadcrumbs(array(array('Tài khoản'))));

function bdtn_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(BDTN_SPORTS[$sport]) ? $sport : 'football');
}

function bdtn_controller_account(): array
{
    return array(
        'data' => bdtnc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => bdtnc_account_url(),
        'noindex' => true,
    );
}
