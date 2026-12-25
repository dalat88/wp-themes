<?php
defined('ABSPATH') || exit;

add_filter('kni_member_look', fn ($look) => array_merge($look, array_intersect_key(kni_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => kni_logo())));

add_filter('knic_chat_rooms', function () {
    $rooms = array();
    foreach (KNI_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('knic_chat_page', fn () => kni_url('stream'));
add_filter('kni_member_page', fn ($on) => $on || in_array(kni_view(), array('stream', 'account'), true));
add_filter('knic_avatar_team_url', fn ($url, $id) => KNI_Media::url('teams', (int) $id), 10, 2);
add_filter('knic_account_crumbs', fn () => kni_breadcrumbs(array(array('Tài khoản'))));

function kni_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KNI_SPORTS[$sport]) ? $sport : 'football');
}

function kni_controller_account(): array
{
    return array(
        'data' => knic_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => knic_account_url(),
        'noindex' => true,
    );
}
