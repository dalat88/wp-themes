<?php
defined('ABSPATH') || exit;

add_filter('kbo_member_look', fn ($look) => array_merge($look, array_intersect_key(kbo_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => kbo_logo())));

add_filter('kboc_chat_rooms', function () {
    $rooms = array();
    foreach (KBO_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('kboc_chat_page', fn () => kbo_url('stream'));
add_filter('kbo_member_page', fn ($on) => $on || in_array(kbo_view(), array('stream', 'account'), true));
add_filter('kboc_avatar_team_url', fn ($url, $id) => KBO_Media::url('teams', (int) $id), 10, 2);
add_filter('kboc_account_crumbs', fn () => kbo_breadcrumbs(array(array('Tài khoản'))));

function kbo_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KBO_SPORTS[$sport]) ? $sport : 'football');
}

function kbo_controller_account(): array
{
    return array(
        'data' => kboc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => kboc_account_url(),
        'noindex' => true,
    );
}
