<?php
defined('ABSPATH') || exit;

function knc_shell_toggle(): string
{
    return '<button class="knc-glyphbtn knc-navlist-flipbtn" type="button" aria-controls="knc-sidestrip" aria-expanded="false" aria-label="Mở menu">' . knc_icon('menu') . '</button>';
}

function knc_shell_find(): string
{
    return '<form class="knc-lookup" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . knc_icon('search')
        . '<label class="screen-reader-text" for="knc-q">Tìm kiếm</label>'
        . '<input id="knc-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="knc-related" aria-expanded="false" data-suggest>'
        . '<div class="knc-related" id="knc-related" role="region" aria-live="polite" hidden></div></form>';
}

function knc_shell_tools(): string
{
    $html = '<button class="knc-glyphbtn knc-summit-style" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knc_icon('moon') . knc_icon('sun') . '</button>';
    return '<div class="knc-summit-toolbar">' . $html . knc_member_button() . '</div>';
}

function knc_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' knc-may-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (knc_menu('main') as $item) {
        $main .= $link($item, 'knc-sidestrip-path') . knc_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (knc_menu_view($item['url']) === 'stream' ? '<i class="knc-speck" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'knc-sidestrip-path knc-sidestrip-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (knc_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (knc_featured() as $id => $l) {
        $cups .= '<a class="knc-sidestrip-cup' . ($here === $id ? ' knc-may-current' : '') . '" href="' . esc_url(knc_league_url($l)) . '"><span class="knc-sidestrip-shield">' . knc_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = knc_menu_links('top');
    return '<aside class="knc-sidestrip" id="knc-sidestrip" aria-label="Điều hướng"><div class="knc-sidestrip-crown">' . knc_logo('knc-sidestrip-logotype')
        . '<button class="knc-glyphbtn knc-sidestrip-shut" type="button" data-drawer-close aria-label="Đóng menu">' . knc_icon('close') . '</button></div>'
        . '<div class="knc-sidestrip-slider"><nav class="knc-sidestrip-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="knc-sidestrip-section" aria-labelledby="knc-rail-cups"><h2 class="knc-sidestrip-titlebit" id="knc-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="knc-sidestrip-section knc-sidestrip-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="knc-sidestrip-closing"><button class="knc-tonebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knc_icon('moon') . knc_icon('sun')
        . '<span class="knc-tonebtn-dark">Giao diện tối</span><span class="knc-tonebtn-light">Giao diện sáng</span></button><span class="knc-sidestrip-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="knc-shadebox" data-drawer-close aria-hidden="true"></div>';
}

function knc_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (knc_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? knc_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="knc-closing-stackcol" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function knc_shell_social(): string
{
    $html = '';
    foreach (knc_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="knc-closing-sharebar">' . $html . '</p>' : '';
}

function knc_shell_foot_bottom(): string
{
    return '<div class="knc-closing-bottom"><p class="knc-closing-wording">© ' . esc_html(knc_today('Y') . ' ' . knc_brand() . '. ' . knc_design('footer_note')) . '</p>'
        . '<nav class="knc-closing-lawbox" aria-label="Chính sách">' . knc_menu_links('legal') . '</nav>'
        . '<a class="knc-closing-grow" href="#main" aria-label="Lên đầu trang">' . knc_icon('up') . '</a></div>';
}

function knc_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = knc_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(knc_url($key)) . '" class="' . trim(($key === 'stream' ? 'knc-may-live' : '') . ($on ? ' knc-may-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . knc_icon(KNC_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="knc-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="knc-navlist-flipbtn" aria-controls="knc-sidestrip" aria-expanded="false">' . knc_icon('menu') . '<span>Menu</span></button></nav>';
}
