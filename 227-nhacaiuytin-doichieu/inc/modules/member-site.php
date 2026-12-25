<?php
defined('ABSPATH') || exit;

add_filter('utdc_member_look', fn ($look) => array_merge($look, array_intersect_key(utdc_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => utdc_logo())));

add_filter('utdcc_chat_rooms', function () {
    $rooms = array();
    foreach (UTDC_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('utdcc_chat_page', fn () => utdc_url('stream'));
add_filter('utdc_member_page', fn ($on) => $on || in_array(utdc_view(), array('stream', 'account'), true));
add_filter('utdcc_avatar_team_url', fn ($url, $id) => UTDC_Media::url('teams', (int) $id), 10, 2);
add_filter('utdcc_account_crumbs', fn () => utdc_breadcrumbs(array(array('Tài khoản'))));

function utdc_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(UTDC_SPORTS[$sport]) ? $sport : 'football');
}

function utdc_controller_account(): array
{
    return array(
        'data' => utdcc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => utdcc_account_url(),
        'noindex' => true,
    );
}
