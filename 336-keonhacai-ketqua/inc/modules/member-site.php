<?php
defined('ABSPATH') || exit;

add_filter('knkq_member_look', fn ($look) => array_merge($look, array_intersect_key(knkq_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => knkq_logo())));

add_filter('knkqc_chat_rooms', function () {
    $rooms = array();
    foreach (KNKQ_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('knkqc_chat_page', fn () => knkq_url('stream'));
add_filter('knkq_member_page', fn ($on) => $on || in_array(knkq_view(), array('stream', 'account'), true));
add_filter('knkqc_avatar_team_url', fn ($url, $id) => KNKQ_Media::url('teams', (int) $id), 10, 2);
add_filter('knkqc_account_crumbs', fn () => knkq_breadcrumbs(array(array('Tài khoản'))));

function knkq_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KNKQ_SPORTS[$sport]) ? $sport : 'football');
}

function knkq_controller_account(): array
{
    return array(
        'data' => knkqc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => knkqc_account_url(),
        'noindex' => true,
    );
}
