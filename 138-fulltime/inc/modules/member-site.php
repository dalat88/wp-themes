<?php
defined('ABSPATH') || exit;

add_filter('ft_member_look', fn ($look) => array_merge($look, array_intersect_key(ft_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => ft_logo())));

add_filter('ftc_chat_rooms', function () {
    $rooms = array();
    foreach (FT_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('ftc_chat_page', fn () => ft_url('stream'));
add_filter('ft_member_page', fn ($on) => $on || in_array(ft_view(), array('stream', 'account'), true));
add_filter('ftc_avatar_team_url', fn ($url, $id) => FT_Media::url('teams', (int) $id), 10, 2);
add_filter('ftc_account_crumbs', fn () => ft_breadcrumbs(array(array('Tài khoản'))));

function ft_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(FT_SPORTS[$sport]) ? $sport : 'football');
}

function ft_controller_account(): array
{
    return array(
        'data' => ftc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => ftc_account_url(),
        'noindex' => true,
    );
}
