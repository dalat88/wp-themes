<?php
defined('ABSPATH') || exit;

add_filter('utou_member_look', fn ($look) => array_merge($look, array_intersect_key(utou_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => utou_logo())));

add_filter('utouc_chat_rooms', function () {
    $rooms = array();
    foreach (UTOU_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('utouc_chat_page', fn () => utou_url('stream'));
add_filter('utou_member_page', fn ($on) => $on || in_array(utou_view(), array('stream', 'account'), true));
add_filter('utouc_avatar_team_url', fn ($url, $id) => UTOU_Media::url('teams', (int) $id), 10, 2);
add_filter('utouc_account_crumbs', fn () => utou_breadcrumbs(array(array('Tài khoản'))));

function utou_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(UTOU_SPORTS[$sport]) ? $sport : 'football');
}

function utou_controller_account(): array
{
    return array(
        'data' => utouc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => utouc_account_url(),
        'noindex' => true,
    );
}
