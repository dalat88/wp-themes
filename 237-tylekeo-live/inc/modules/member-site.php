<?php
defined('ABSPATH') || exit;

add_filter('tll_member_look', fn ($look) => array_merge($look, array_intersect_key(tll_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => tll_logo())));

add_filter('tllc_chat_rooms', function () {
    $rooms = array();
    foreach (TLL_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('tllc_chat_page', fn () => tll_url('stream'));
add_filter('tll_member_page', fn ($on) => $on || in_array(tll_view(), array('stream', 'account'), true));
add_filter('tllc_avatar_team_url', fn ($url, $id) => TLL_Media::url('teams', (int) $id), 10, 2);
add_filter('tllc_account_crumbs', fn () => tll_breadcrumbs(array(array('Tài khoản'))));

function tll_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(TLL_SPORTS[$sport]) ? $sport : 'football');
}

function tll_controller_account(): array
{
    return array(
        'data' => tllc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => tllc_account_url(),
        'noindex' => true,
    );
}
