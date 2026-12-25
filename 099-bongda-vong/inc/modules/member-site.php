<?php
defined('ABSPATH') || exit;

add_filter('bzvo_member_look', fn ($look) => array_merge($look, array_intersect_key(bzvo_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => bzvo_logo())));

add_filter('bzvoc_chat_rooms', function () {
    $rooms = array();
    foreach (BZVO_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('bzvoc_chat_page', fn () => bzvo_url('stream'));
add_filter('bzvo_member_page', fn ($on) => $on || in_array(bzvo_view(), array('stream', 'account'), true));
add_filter('bzvoc_avatar_team_url', fn ($url, $id) => BZVO_Media::url('teams', (int) $id), 10, 2);
add_filter('bzvoc_account_crumbs', fn () => bzvo_breadcrumbs(array(array('Tài khoản'))));

function bzvo_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(BZVO_SPORTS[$sport]) ? $sport : 'football');
}

function bzvo_controller_account(): array
{
    return array(
        'data' => bzvoc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => bzvoc_account_url(),
        'noindex' => true,
    );
}
