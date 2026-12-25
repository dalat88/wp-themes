<?php
defined('ABSPATH') || exit;

add_filter('gl_member_look', fn ($look) => array_merge($look, array_intersect_key(gl_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => gl_logo())));

add_filter('glc_chat_rooms', function () {
    $rooms = array();
    foreach (GL_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('glc_chat_page', fn () => gl_url('stream'));
add_filter('gl_member_page', fn ($on) => $on || in_array(gl_view(), array('stream', 'account'), true));
add_filter('glc_avatar_team_url', fn ($url, $id) => GL_Media::url('teams', (int) $id), 10, 2);
add_filter('glc_account_crumbs', fn () => gl_breadcrumbs(array(array('Tài khoản'))));

function gl_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(GL_SPORTS[$sport]) ? $sport : 'football');
}

function gl_controller_account(): array
{
    return array(
        'data' => glc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => glc_account_url(),
        'noindex' => true,
    );
}
