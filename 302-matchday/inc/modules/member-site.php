<?php
defined('ABSPATH') || exit;

add_filter('md_member_look', fn ($look) => array_merge($look, array_intersect_key(md_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => md_logo())));

add_filter('mdc_chat_rooms', function () {
    $rooms = array();
    foreach (MD_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('mdc_chat_page', fn () => md_url('stream'));
add_filter('md_member_page', fn ($on) => $on || in_array(md_view(), array('stream', 'account'), true));
add_filter('mdc_avatar_team_url', fn ($url, $id) => MD_Media::url('teams', (int) $id), 10, 2);
add_filter('mdc_account_crumbs', fn () => md_breadcrumbs(array(array('Tài khoản'))));

function md_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(MD_SPORTS[$sport]) ? $sport : 'football');
}

function md_controller_account(): array
{
    return array(
        'data' => mdc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => mdc_account_url(),
        'noindex' => true,
    );
}
