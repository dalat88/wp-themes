<?php
defined('ABSPATH') || exit;

add_filter('gosc_member_look', fn ($look) => array_merge($look, array_intersect_key(gosc_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => gosc_logo())));

add_filter('goscc_chat_rooms', function () {
    $rooms = array();
    foreach (GOSC_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('goscc_chat_page', fn () => gosc_url('stream'));
add_filter('gosc_member_page', fn ($on) => $on || in_array(gosc_view(), array('stream', 'account'), true));
add_filter('goscc_avatar_team_url', fn ($url, $id) => GOSC_Media::url('teams', (int) $id), 10, 2);
add_filter('goscc_account_crumbs', fn () => gosc_breadcrumbs(array(array('Tài khoản'))));

function gosc_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(GOSC_SPORTS[$sport]) ? $sport : 'football');
}

function gosc_controller_account(): array
{
    return array(
        'data' => goscc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => goscc_account_url(),
        'noindex' => true,
    );
}
