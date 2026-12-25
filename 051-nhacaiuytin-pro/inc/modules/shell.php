<?php
defined('ABSPATH') || exit;

function ncp_shell_toggle(): string
{
    return '<button class="ncp-glyphbtn ncp-menubox-flipbtn" type="button" aria-controls="ncp-sidestrip" aria-expanded="false" aria-label="Mở menu">' . ncp_icon('menu') . '</button>';
}

function ncp_shell_find(): string
{
    return '<form class="ncp-discover" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . ncp_icon('search')
        . '<label class="screen-reader-text" for="ncp-q">Tìm kiếm</label>'
        . '<input id="ncp-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="ncp-recommend" aria-expanded="false" data-suggest>'
        . '<div class="ncp-recommend" id="ncp-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function ncp_shell_tools(): string
{
    $html = '<button class="ncp-glyphbtn ncp-summit-style" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . ncp_icon('moon') . ncp_icon('sun') . '</button>';
    return '<div class="ncp-summit-toolbar">' . $html . ncp_member_button() . '</div>';
}

function ncp_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' ncp-has-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (ncp_menu('main') as $item) {
        $main .= $link($item, 'ncp-sidestrip-anchor') . ncp_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (ncp_menu_view($item['url']) === 'stream' ? '<i class="ncp-point" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'ncp-sidestrip-anchor ncp-sidestrip-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (ncp_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (ncp_featured() as $id => $l) {
        $cups .= '<a class="ncp-sidestrip-cup' . ($here === $id ? ' ncp-has-current' : '') . '" href="' . esc_url(ncp_league_url($l)) . '"><span class="ncp-sidestrip-insignia">' . ncp_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = ncp_menu_links('top');
    return '<aside class="ncp-sidestrip" id="ncp-sidestrip" aria-label="Điều hướng"><div class="ncp-sidestrip-lintel">' . ncp_logo('ncp-sidestrip-symbol')
        . '<button class="ncp-glyphbtn ncp-sidestrip-exit" type="button" data-drawer-close aria-label="Đóng menu">' . ncp_icon('close') . '</button></div>'
        . '<div class="ncp-sidestrip-slider"><nav class="ncp-sidestrip-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="ncp-sidestrip-partbox" aria-labelledby="ncp-rail-cups"><h2 class="ncp-sidestrip-tagtext" id="ncp-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="ncp-sidestrip-partbox ncp-sidestrip-facts" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="ncp-sidestrip-ground"><button class="ncp-tonebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . ncp_icon('moon') . ncp_icon('sun')
        . '<span class="ncp-tonebtn-dark">Giao diện tối</span><span class="ncp-tonebtn-light">Giao diện sáng</span></button><span class="ncp-sidestrip-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="ncp-mask" data-drawer-close aria-hidden="true"></div>';
}

function ncp_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (ncp_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? ncp_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="ncp-ground-stackcol" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function ncp_shell_social(): string
{
    $html = '';
    foreach (ncp_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="ncp-ground-community">' . $html . '</p>' : '';
}

function ncp_shell_foot_bottom(): string
{
    return '<div class="ncp-ground-bottom"><p class="ncp-ground-passage">© ' . esc_html(ncp_today('Y') . ' ' . ncp_brand() . '. ' . ncp_design('footer_note')) . '</p>'
        . '<nav class="ncp-ground-terms" aria-label="Chính sách">' . ncp_menu_links('legal') . '</nav>'
        . '<a class="ncp-ground-higher" href="#main" aria-label="Lên đầu trang">' . ncp_icon('up') . '</a></div>';
}

function ncp_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = ncp_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(ncp_url($key)) . '" class="' . trim(($key === 'stream' ? 'ncp-has-live' : '') . ($on ? ' ncp-has-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . ncp_icon(NCP_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="ncp-dockbar" aria-label="Lối tắt">' . $html . '<button type="button" class="ncp-menubox-flipbtn" aria-controls="ncp-sidestrip" aria-expanded="false">' . ncp_icon('menu') . '<span>Menu</span></button></nav>';
}
