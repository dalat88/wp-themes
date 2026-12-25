<?php
defined('ABSPATH') || exit;

add_filter('kngd_member_look', fn ($look) => array_merge($look, array_intersect_key(kngd_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => kngd_logo())));

add_filter('kngdc_chat_rooms', function () {
    $rooms = array();
    foreach (KNGD_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('kngdc_chat_page', fn () => kngd_url('stream'));
add_filter('kngd_member_page', fn ($on) => $on || in_array(kngd_view(), array('stream', 'account'), true));
add_filter('kngdc_avatar_team_url', fn ($url, $id) => KNGD_Media::url('teams', (int) $id), 10, 2);
add_filter('kngdc_account_crumbs', fn () => kngd_breadcrumbs(array(array('Tài khoản'))));

function kngd_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KNGD_SPORTS[$sport]) ? $sport : 'football');
}

function kngd_controller_account(): array
{
    return array(
        'data' => kngdc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => kngdc_account_url(),
        'noindex' => true,
    );
}
