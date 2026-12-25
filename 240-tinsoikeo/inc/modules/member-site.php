<?php
defined('ABSPATH') || exit;

add_filter('tsk_member_look', fn ($look) => array_merge($look, array_intersect_key(tsk_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => tsk_logo())));

add_filter('tskc_chat_rooms', function () {
    $rooms = array();
    foreach (TSK_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('tskc_chat_page', fn () => tsk_url('stream'));
add_filter('tsk_member_page', fn ($on) => $on || in_array(tsk_view(), array('stream', 'account'), true));
add_filter('tskc_avatar_team_url', fn ($url, $id) => TSK_Media::url('teams', (int) $id), 10, 2);
add_filter('tskc_account_crumbs', fn () => tsk_breadcrumbs(array(array('Tài khoản'))));

function tsk_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(TSK_SPORTS[$sport]) ? $sport : 'football');
}

function tsk_controller_account(): array
{
    return array(
        'data' => tskc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => tskc_account_url(),
        'noindex' => true,
    );
}
