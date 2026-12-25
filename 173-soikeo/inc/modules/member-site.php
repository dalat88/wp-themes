<?php
defined('ABSPATH') || exit;

add_filter('skb_member_look', fn ($look) => array_merge($look, array_intersect_key(skb_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => skb_logo())));

add_filter('skbc_chat_rooms', function () {
    $rooms = array();
    foreach (SKB_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('skbc_chat_page', fn () => skb_url('stream'));
add_filter('skb_member_page', fn ($on) => $on || in_array(skb_view(), array('stream', 'account'), true));
add_filter('skbc_avatar_team_url', fn ($url, $id) => SKB_Media::url('teams', (int) $id), 10, 2);
add_filter('skbc_account_crumbs', fn () => skb_breadcrumbs(array(array('Tài khoản'))));

function skb_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(SKB_SPORTS[$sport]) ? $sport : 'football');
}

function skb_controller_account(): array
{
    return array(
        'data' => skbc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => skbc_account_url(),
        'noindex' => true,
    );
}
