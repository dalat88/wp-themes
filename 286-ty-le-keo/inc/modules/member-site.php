<?php
defined('ABSPATH') || exit;

add_filter('tyl_member_look', fn ($look) => array_merge($look, array_intersect_key(tyl_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => tyl_logo())));

add_filter('tylc_chat_rooms', function () {
    $rooms = array();
    foreach (TYL_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('tylc_chat_page', fn () => tyl_url('stream'));
add_filter('tyl_member_page', fn ($on) => $on || in_array(tyl_view(), array('stream', 'account'), true));
add_filter('tylc_avatar_team_url', fn ($url, $id) => TYL_Media::url('teams', (int) $id), 10, 2);
add_filter('tylc_account_crumbs', fn () => tyl_breadcrumbs(array(array('Tài khoản'))));

function tyl_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(TYL_SPORTS[$sport]) ? $sport : 'football');
}

function tyl_controller_account(): array
{
    return array(
        'data' => tylc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => tylc_account_url(),
        'noindex' => true,
    );
}
