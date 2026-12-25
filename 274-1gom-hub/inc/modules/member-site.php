<?php
defined('ABSPATH') || exit;

add_filter('gohu_member_look', fn ($look) => array_merge($look, array_intersect_key(gohu_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => gohu_logo())));

add_filter('gohuc_chat_rooms', function () {
    $rooms = array();
    foreach (GOHU_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('gohuc_chat_page', fn () => gohu_url('stream'));
add_filter('gohu_member_page', fn ($on) => $on || in_array(gohu_view(), array('stream', 'account'), true));
add_filter('gohuc_avatar_team_url', fn ($url, $id) => GOHU_Media::url('teams', (int) $id), 10, 2);
add_filter('gohuc_account_crumbs', fn () => gohu_breadcrumbs(array(array('Tài khoản'))));

function gohu_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(GOHU_SPORTS[$sport]) ? $sport : 'football');
}

function gohu_controller_account(): array
{
    return array(
        'data' => gohuc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => gohuc_account_url(),
        'noindex' => true,
    );
}
