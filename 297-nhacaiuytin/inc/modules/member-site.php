<?php
defined('ABSPATH') || exit;

add_filter('ncu_member_look', fn ($look) => array_merge($look, array_intersect_key(ncu_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => ncu_logo())));

add_filter('ncuc_chat_rooms', function () {
    $rooms = array();
    foreach (NCU_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('ncuc_chat_page', fn () => ncu_url('stream'));
add_filter('ncu_member_page', fn ($on) => $on || in_array(ncu_view(), array('stream', 'account'), true));
add_filter('ncuc_avatar_team_url', fn ($url, $id) => NCU_Media::url('teams', (int) $id), 10, 2);
add_filter('ncuc_account_crumbs', fn () => ncu_breadcrumbs(array(array('Tài khoản'))));

function ncu_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(NCU_SPORTS[$sport]) ? $sport : 'football');
}

function ncu_controller_account(): array
{
    return array(
        'data' => ncuc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => ncuc_account_url(),
        'noindex' => true,
    );
}
