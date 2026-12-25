<?php
defined('ABSPATH') || exit;

add_filter('gom_member_look', fn ($look) => array_merge($look, array_intersect_key(gom_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => gom_logo())));

add_filter('gomc_chat_rooms', function () {
    $rooms = array();
    foreach (GOM_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('gomc_chat_page', fn () => gom_url('stream'));
add_filter('gom_member_page', fn ($on) => $on || in_array(gom_view(), array('stream', 'account'), true));
add_filter('gomc_avatar_team_url', fn ($url, $id) => GOM_Media::url('teams', (int) $id), 10, 2);
add_filter('gomc_account_crumbs', fn () => gom_breadcrumbs(array(array('Tài khoản'))));

function gom_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(GOM_SPORTS[$sport]) ? $sport : 'football');
}

function gom_controller_account(): array
{
    return array(
        'data' => gomc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => gomc_account_url(),
        'noindex' => true,
    );
}
