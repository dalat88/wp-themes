<?php
defined('ABSPATH') || exit;

add_filter('nct_member_look', fn ($look) => array_merge($look, array_intersect_key(nct_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => nct_logo())));

add_filter('nctc_chat_rooms', function () {
    $rooms = array();
    foreach (NCT_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('nctc_chat_page', fn () => nct_url('stream'));
add_filter('nct_member_page', fn ($on) => $on || in_array(nct_view(), array('stream', 'account'), true));
add_filter('nctc_avatar_team_url', fn ($url, $id) => NCT_Media::url('teams', (int) $id), 10, 2);
add_filter('nctc_account_crumbs', fn () => nct_breadcrumbs(array(array('Tài khoản'))));

function nct_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(NCT_SPORTS[$sport]) ? $sport : 'football');
}

function nct_controller_account(): array
{
    return array(
        'data' => nctc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => nctc_account_url(),
        'noindex' => true,
    );
}
