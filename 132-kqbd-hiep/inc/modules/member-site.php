<?php
defined('ABSPATH') || exit;

add_filter('kzhi_member_look', fn ($look) => array_merge($look, array_intersect_key(kzhi_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => kzhi_logo())));

add_filter('kzhic_chat_rooms', function () {
    $rooms = array();
    foreach (KZHI_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('kzhic_chat_page', fn () => kzhi_url('stream'));
add_filter('kzhi_member_page', fn ($on) => $on || in_array(kzhi_view(), array('stream', 'account'), true));
add_filter('kzhic_avatar_team_url', fn ($url, $id) => KZHI_Media::url('teams', (int) $id), 10, 2);
add_filter('kzhic_account_crumbs', fn () => kzhi_breadcrumbs(array(array('Tài khoản'))));

function kzhi_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(KZHI_SPORTS[$sport]) ? $sport : 'football');
}

function kzhi_controller_account(): array
{
    return array(
        'data' => kzhic_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => kzhic_account_url(),
        'noindex' => true,
    );
}
