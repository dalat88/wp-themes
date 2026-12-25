<?php
defined('ABSPATH') || exit;

function bdhh_shell_bar(): string
{
    return '<div class="bdhh-rod"><div class="bdhh-rod-within"><span class="bdhh-rod-dayone">' . esc_html(bdhh_date_label(bdhh_today())) . ' · GMT+7</span><nav class="bdhh-rod-pointers" aria-label="Liên kết nhanh">' . bdhh_menu_links('top') . '</nav></div></div>';
}

function bdhh_shell_leagues(): string
{
    $here = (int) (bdhh_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (bdhh_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(bdhh_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . bdhh_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="bdhh-cups" aria-label="Giải đấu hàng đầu"><div class="bdhh-cups-within">' . $html . '</div></nav>';
}

function bdhh_shell_toggle(): string
{
    return '<button class="bdhh-roundbtn bdhh-navlist-turnbtn" type="button" aria-controls="bdhh-aisle" aria-expanded="false" aria-label="Mở menu">' . bdhh_icon('menu') . '</button>';
}

function bdhh_shell_find(): string
{
    return '<form class="bdhh-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . bdhh_icon('search')
        . '<label class="screen-reader-text" for="bdhh-q">Tìm kiếm</label>'
        . '<input id="bdhh-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="bdhh-related" aria-expanded="false" data-suggest>'
        . '<div class="bdhh-related" id="bdhh-related" role="region" aria-live="polite" hidden></div></form>';
}

function bdhh_shell_tools(): string
{
    $html = '<button class="bdhh-roundbtn bdhh-upper-method" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bdhh_icon('moon') . bdhh_icon('sun') . '</button>';
    return '<div class="bdhh-upper-utilities">' . $html . bdhh_member_button() . '</div>';
}

function bdhh_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' bdhh-at-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (bdhh_menu('main') as $item) {
        $main .= $link($item, 'bdhh-aisle-hyperlink') . bdhh_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (bdhh_menu_view($item['url']) === 'stream' ? '<i class="bdhh-spot" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'bdhh-aisle-hyperlink bdhh-aisle-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (bdhh_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (bdhh_featured() as $id => $l) {
        $cups .= '<a class="bdhh-aisle-cup' . ($here === $id ? ' bdhh-at-current' : '') . '" href="' . esc_url(bdhh_league_url($l)) . '"><span class="bdhh-aisle-coat">' . bdhh_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = bdhh_menu_links('top');
    return '<aside class="bdhh-aisle" id="bdhh-aisle" aria-label="Điều hướng"><div class="bdhh-aisle-upperbar">' . bdhh_logo('bdhh-aisle-logotype')
        . '<button class="bdhh-roundbtn bdhh-aisle-shut" type="button" data-drawer-close aria-label="Đóng menu">' . bdhh_icon('close') . '</button></div>'
        . '<div class="bdhh-aisle-roll"><nav class="bdhh-aisle-compass" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="bdhh-aisle-sector" aria-labelledby="bdhh-rail-cups"><h2 class="bdhh-aisle-namebox" id="bdhh-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="bdhh-aisle-sector bdhh-aisle-facts" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="bdhh-aisle-ground"><button class="bdhh-lampbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bdhh_icon('moon') . bdhh_icon('sun')
        . '<span class="bdhh-lampbtn-dark">Giao diện tối</span><span class="bdhh-lampbtn-light">Giao diện sáng</span></button><span class="bdhh-aisle-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="bdhh-shadebox" data-drawer-close aria-hidden="true"></div>';
}

function bdhh_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (bdhh_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? bdhh_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="bdhh-ground-lane" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function bdhh_shell_social(): string
{
    $html = '';
    foreach (bdhh_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="bdhh-ground-contacts">' . $html . '</p>' : '';
}

function bdhh_shell_foot_bottom(): string
{
    return '<div class="bdhh-ground-bottom"><p class="bdhh-ground-prose">© ' . esc_html(bdhh_today('Y') . ' ' . bdhh_brand() . '. ' . bdhh_design('footer_note')) . '</p>'
        . '<nav class="bdhh-ground-notices" aria-label="Chính sách">' . bdhh_menu_links('legal') . '</nav>'
        . '<a class="bdhh-ground-grow" href="#main" aria-label="Lên đầu trang">' . bdhh_icon('up') . '</a></div>';
}

function bdhh_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = bdhh_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(bdhh_url($key)) . '" class="' . trim(($key === 'stream' ? 'bdhh-at-live' : '') . ($on ? ' bdhh-at-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . bdhh_icon(BDHH_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="bdhh-dockbar" aria-label="Lối tắt">' . $html . '<button type="button" class="bdhh-navlist-turnbtn" aria-controls="bdhh-aisle" aria-expanded="false">' . bdhh_icon('menu') . '<span>Menu</span></button></nav>';
}
