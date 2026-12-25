<?php
defined('ABSPATH') || exit;

add_filter('knpr_member_look', fn ($look) => array_merge($look, array_intersect_key(knpr_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => knpr_logo())));

add_filter('knprc_chat_rooms', function () {
    $rooms = array();
    foreach (KNPR_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('knprc_chat_page', fn () => knpr_url('stream'));
add_filter('knpr_member_page', fn ($on) => $on || in_array(knpr_view(), array('stream', 'account'), true));
add_filter('knprc_avatar_team_url', fn ($url, $id) => KNPR_Media::url('teams', (int) $id), 10, 2);
add_filter('knprc_account_crumbs', fn () => knpr_breadcrumbs(array(array('Tài khoản'))));

function knpr_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KNPR_SPORTS[$sport]) ? $sport : 'football');
}

function knpr_controller_account(): array
{
    return array(
        'data' => knprc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => knprc_account_url(),
        'noindex' => true,
    );
}
