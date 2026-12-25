<?php
defined('ABSPATH') || exit;

add_filter('gokq_member_look', fn ($look) => array_merge($look, array_intersect_key(gokq_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => gokq_logo())));

add_filter('gokqc_chat_rooms', function () {
    $rooms = array();
    foreach (GOKQ_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('gokqc_chat_page', fn () => gokq_url('stream'));
add_filter('gokq_member_page', fn ($on) => $on || in_array(gokq_view(), array('stream', 'account'), true));
add_filter('gokqc_avatar_team_url', fn ($url, $id) => GOKQ_Media::url('teams', (int) $id), 10, 2);
add_filter('gokqc_account_crumbs', fn () => gokq_breadcrumbs(array(array('Tài khoản'))));

function gokq_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(GOKQ_SPORTS[$sport]) ? $sport : 'football');
}

function gokq_controller_account(): array
{
    return array(
        'data' => gokqc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => gokqc_account_url(),
        'noindex' => true,
    );
}
