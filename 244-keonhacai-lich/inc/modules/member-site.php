<?php
defined('ABSPATH') || exit;

add_filter('knli_member_look', fn ($look) => array_merge($look, array_intersect_key(knli_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => knli_logo())));

add_filter('knlic_chat_rooms', function () {
    $rooms = array();
    foreach (KNLI_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('knlic_chat_page', fn () => knli_url('stream'));
add_filter('knli_member_page', fn ($on) => $on || in_array(knli_view(), array('stream', 'account'), true));
add_filter('knlic_avatar_team_url', fn ($url, $id) => KNLI_Media::url('teams', (int) $id), 10, 2);
add_filter('knlic_account_crumbs', fn () => knli_breadcrumbs(array(array('Tài khoản'))));

function knli_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KNLI_SPORTS[$sport]) ? $sport : 'football');
}

function knli_controller_account(): array
{
    return array(
        'data' => knlic_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => knlic_account_url(),
        'noindex' => true,
    );
}
