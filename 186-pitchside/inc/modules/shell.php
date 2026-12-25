<?php
defined('ABSPATH') || exit;

function ps_shell_leagues(): string
{
    $here = (int) (ps_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (ps_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(ps_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . ps_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="ps-cups" aria-label="Giải đấu hàng đầu"><div class="ps-cups-inward">' . $html . '</div></nav>';
}

function ps_shell_toggle(): string
{
    return '<button class="ps-signbtn ps-menulist-switchbtn" type="button" aria-controls="ps-column" aria-expanded="false" aria-label="Mở menu">' . ps_icon('menu') . '</button>';
}

function ps_shell_find(): string
{
    return '<form class="ps-search" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . ps_icon('search')
        . '<label class="screen-reader-text" for="ps-q">Tìm kiếm</label>'
        . '<input id="ps-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="ps-related" aria-expanded="false" data-suggest>'
        . '<div class="ps-related" id="ps-related" role="region" aria-live="polite" hidden></div></form>';
}

function ps_shell_tools(): string
{
    $html = '<button class="ps-signbtn ps-upper-kind" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . ps_icon('moon') . ps_icon('sun') . '</button>';
    return '<div class="ps-upper-kit">' . $html . ps_member_button() . '</div>';
}

function ps_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' ps-may-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (ps_menu('main') as $item) {
        $main .= $link($item, 'ps-column-anchor') . ps_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (ps_menu_view($item['url']) === 'stream' ? '<i class="ps-pin" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'ps-column-anchor ps-column-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (ps_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (ps_featured() as $id => $l) {
        $cups .= '<a class="ps-column-cup' . ($here === $id ? ' ps-may-current' : '') . '" href="' . esc_url(ps_league_url($l)) . '"><span class="ps-column-coat">' . ps_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = ps_menu_links('top');
    return '<aside class="ps-column" id="ps-column" aria-label="Điều hướng"><div class="ps-column-upperbar">' . ps_logo('ps-column-symbol')
        . '<button class="ps-signbtn ps-column-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . ps_icon('close') . '</button></div>'
        . '<div class="ps-column-scroller"><nav class="ps-column-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="ps-column-chapter" aria-labelledby="ps-rail-cups"><h2 class="ps-column-lettering" id="ps-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="ps-column-chapter ps-column-infobox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="ps-column-closing"><button class="ps-themebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . ps_icon('moon') . ps_icon('sun')
        . '<span class="ps-themebtn-dark">Giao diện tối</span><span class="ps-themebtn-light">Giao diện sáng</span></button><span class="ps-column-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="ps-shadebox" data-drawer-close aria-hidden="true"></div>';
}

function ps_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (ps_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? ps_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="ps-closing-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function ps_shell_social(): string
{
    $html = '';
    foreach (ps_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="ps-closing-community">' . $html . '</p>' : '';
}

function ps_shell_foot_bottom(): string
{
    return '<div class="ps-closing-bottom"><p class="ps-closing-prose">© ' . esc_html(ps_today('Y') . ' ' . ps_brand() . '. ' . ps_design('footer_note')) . '</p>'
        . '<nav class="ps-closing-notices" aria-label="Chính sách">' . ps_menu_links('legal') . '</nav>'
        . '<a class="ps-closing-higher" href="#main" aria-label="Lên đầu trang">' . ps_icon('up') . '</a></div>';
}

function ps_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = ps_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(ps_url($key)) . '" class="' . trim(($key === 'stream' ? 'ps-may-live' : '') . ($on ? ' ps-may-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . ps_icon(PS_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="ps-dockbar" aria-label="Lối tắt">' . $html . '<button type="button" class="ps-menulist-switchbtn" aria-controls="ps-column" aria-expanded="false">' . ps_icon('menu') . '<span>Menu</span></button></nav>';
}
