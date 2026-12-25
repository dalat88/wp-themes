<?php
defined('ABSPATH') || exit;

add_filter('kzlu_member_look', fn ($look) => array_merge($look, array_intersect_key(kzlu_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => kzlu_logo())));

add_filter('kzluc_chat_rooms', function () {
    $rooms = array();
    foreach (KZLU_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('kzluc_chat_page', fn () => kzlu_url('stream'));
add_filter('kzlu_member_page', fn ($on) => $on || in_array(kzlu_view(), array('stream', 'account'), true));
add_filter('kzluc_avatar_team_url', fn ($url, $id) => KZLU_Media::url('teams', (int) $id), 10, 2);
add_filter('kzluc_account_crumbs', fn () => kzlu_breadcrumbs(array(array('Tài khoản'))));

function kzlu_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KZLU_SPORTS[$sport]) ? $sport : 'football');
}

function kzlu_controller_account(): array
{
    return array(
        'data' => kzluc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => kzluc_account_url(),
        'noindex' => true,
    );
}
