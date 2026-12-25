<?php
defined('ABSPATH') || exit;

add_filter('gml_member_look', fn ($look) => array_merge($look, array_intersect_key(gml_design(), array_flip(array('brand', 'header', 'accent', 'text', 'logo_text', 'logo_hi'))), array('logo' => gml_logo())));

add_filter('gmlc_chat_rooms', function () {
    $rooms = array();
    foreach (GML_SPORTS as $sport => $label) {
        $rooms['live-' . $sport] = $label;
    }
    return $rooms;
});
add_filter('gmlc_chat_page', fn () => gml_url('stream'));
add_filter('gml_member_page', fn ($on) => $on || in_array(gml_view(), array('stream', 'account'), true));
add_filter('gmlc_avatar_team_url', fn ($url, $id) => GML_Media::url('teams', (int) $id), 10, 2);
add_filter('gmlc_account_crumbs', fn () => gml_breadcrumbs(array(array('Tài khoản'))));

function gml_chat_room(?array $stream): string
{
    $sport = (string) ($stream['sport'] ?? 'football');
    return 'live-' . (isset(GML_SPORTS[$sport]) ? $sport : 'football');
}

function gml_controller_account(): array
{
    return array(
        'data' => gmlc_account_state(),
        'title' => 'Tài khoản của tôi',
        'desc' => '',
        'canonical' => gmlc_account_url(),
        'noindex' => true,
    );
}
