<?php
defined('ABSPATH') || exit;

add_filter('blu_member_look', fn ($look) => array_merge($look, array_intersect_key(blu_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => blu_logo())));

add_filter('bluc_chat_rooms', function () {
    $rooms = array();
    foreach (BLU_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('bluc_chat_page', fn () => blu_url('stream'));
add_filter('blu_member_page', fn ($on) => $on || in_array(blu_view(), array('stream', 'account'), true));
add_filter('bluc_avatar_team_url', fn ($url, $id) => BLU_Media::url('teams', (int) $id), 10, 2);
add_filter('bluc_account_crumbs', fn () => blu_breadcrumbs(array(array('Tài khoản'))));

function blu_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(BLU_SPORTS[$sport]) ? $sport : 'football');
}

function blu_controller_account(): array
{
    return array(
        'data' => bluc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => bluc_account_url(),
        'noindex' => true,
    );
}
