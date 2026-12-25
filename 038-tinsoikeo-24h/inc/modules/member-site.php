<?php
defined('ABSPATH') || exit;

add_filter('tsh_member_look', fn ($look) => array_merge($look, array_intersect_key(tsh_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => tsh_logo())));

add_filter('tshc_chat_rooms', function () {
    $rooms = array();
    foreach (TSH_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('tshc_chat_page', fn () => tsh_url('stream'));
add_filter('tsh_member_page', fn ($on) => $on || in_array(tsh_view(), array('stream', 'account'), true));
add_filter('tshc_avatar_team_url', fn ($url, $id) => TSH_Media::url('teams', (int) $id), 10, 2);
add_filter('tshc_account_crumbs', fn () => tsh_breadcrumbs(array(array('Tài khoản'))));

function tsh_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(TSH_SPORTS[$sport]) ? $sport : 'football');
}

function tsh_controller_account(): array
{
    return array(
        'data' => tshc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => tshc_account_url(),
        'noindex' => true,
    );
}
