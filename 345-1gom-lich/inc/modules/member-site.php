<?php
defined('ABSPATH') || exit;

add_filter('goli_member_look', fn ($look) => array_merge($look, array_intersect_key(goli_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => goli_logo())));

add_filter('golic_chat_rooms', function () {
    $rooms = array();
    foreach (GOLI_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('golic_chat_page', fn () => goli_url('stream'));
add_filter('goli_member_page', fn ($on) => $on || in_array(goli_view(), array('stream', 'account'), true));
add_filter('golic_avatar_team_url', fn ($url, $id) => GOLI_Media::url('teams', (int) $id), 10, 2);
add_filter('golic_account_crumbs', fn () => goli_breadcrumbs(array(array('Tài khoản'))));

function goli_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(GOLI_SPORTS[$sport]) ? $sport : 'football');
}

function goli_controller_account(): array
{
    return array(
        'data' => golic_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => golic_account_url(),
        'noindex' => true,
    );
}
