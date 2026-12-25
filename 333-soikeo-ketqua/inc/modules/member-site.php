<?php
defined('ABSPATH') || exit;

add_filter('skkq_member_look', fn ($look) => array_merge($look, array_intersect_key(skkq_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => skkq_logo())));

add_filter('skkqc_chat_rooms', function () {
    $rooms = array();
    foreach (SKKQ_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('skkqc_chat_page', fn () => skkq_url('stream'));
add_filter('skkq_member_page', fn ($on) => $on || in_array(skkq_view(), array('stream', 'account'), true));
add_filter('skkqc_avatar_team_url', fn ($url, $id) => SKKQ_Media::url('teams', (int) $id), 10, 2);
add_filter('skkqc_account_crumbs', fn () => skkq_breadcrumbs(array(array('Tài khoản'))));

function skkq_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(SKKQ_SPORTS[$sport]) ? $sport : 'football');
}

function skkq_controller_account(): array
{
    return array(
        'data' => skkqc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => skkqc_account_url(),
        'noindex' => true,
    );
}
