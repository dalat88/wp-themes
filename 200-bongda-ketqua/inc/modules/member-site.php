<?php
defined('ABSPATH') || exit;

add_filter('bdkq_member_look', fn ($look) => array_merge($look, array_intersect_key(bdkq_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => bdkq_logo())));

add_filter('bdkqc_chat_rooms', function () {
    $rooms = array();
    foreach (BDKQ_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('bdkqc_chat_page', fn () => bdkq_url('stream'));
add_filter('bdkq_member_page', fn ($on) => $on || in_array(bdkq_view(), array('stream', 'account'), true));
add_filter('bdkqc_avatar_team_url', fn ($url, $id) => BDKQ_Media::url('teams', (int) $id), 10, 2);
add_filter('bdkqc_account_crumbs', fn () => bdkq_breadcrumbs(array(array('Tài khoản'))));

function bdkq_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(BDKQ_SPORTS[$sport]) ? $sport : 'football');
}

function bdkq_controller_account(): array
{
    return array(
        'data' => bdkqc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => bdkqc_account_url(),
        'noindex' => true,
    );
}
