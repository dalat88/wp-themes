<?php
defined('ABSPATH') || exit;

function knbd_shell_toggle(): string
{
    return '<button class="knbd-signbtn knbd-dropdown-togglebox" type="button" aria-controls="knbd-siding" aria-expanded="false" aria-label="Mở menu">' . knbd_icon('menu') . '</button>';
}

function knbd_shell_find(): string
{
    return '<form class="knbd-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . knbd_icon('search')
        . '<label class="screen-reader-text" for="knbd-q">Tìm kiếm</label>'
        . '<input id="knbd-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="knbd-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="knbd-relatedbox" id="knbd-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function knbd_shell_tools(): string
{
    $html = '<button class="knbd-signbtn knbd-summit-style" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knbd_icon('moon') . knbd_icon('sun') . '</button>';
    return '<div class="knbd-summit-toolbar">' . $html . knbd_member_button() . '</div>';
}

function knbd_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' knbd-has-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (knbd_menu('main') as $item) {
        $main .= $link($item, 'knbd-siding-path') . knbd_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (knbd_menu_view($item['url']) === 'stream' ? '<i class="knbd-speck" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'knbd-siding-path knbd-siding-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (knbd_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (knbd_featured() as $id => $l) {
        $cups .= '<a class="knbd-siding-cup' . ($here === $id ? ' knbd-has-current' : '') . '" href="' . esc_url(knbd_league_url($l)) . '"><span class="knbd-siding-teamlogo">' . knbd_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = knbd_menu_links('top');
    return '<aside class="knbd-siding" id="knbd-siding" aria-label="Điều hướng"><div class="knbd-siding-crown">' . knbd_logo('knbd-siding-emblem')
        . '<button class="knbd-signbtn knbd-siding-shut" type="button" data-drawer-close aria-label="Đóng menu">' . knbd_icon('close') . '</button></div>'
        . '<div class="knbd-siding-slider"><nav class="knbd-siding-pilot" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="knbd-siding-sector" aria-labelledby="knbd-rail-cups"><h2 class="knbd-siding-titlebit" id="knbd-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="knbd-siding-sector knbd-siding-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="knbd-siding-base"><button class="knbd-themebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knbd_icon('moon') . knbd_icon('sun')
        . '<span class="knbd-themebtn-dark">Giao diện tối</span><span class="knbd-themebtn-light">Giao diện sáng</span></button><span class="knbd-siding-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="knbd-shadebox" data-drawer-close aria-hidden="true"></div>';
}

function knbd_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (knbd_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? knbd_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="knbd-base-lane" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function knbd_shell_social(): string
{
    $html = '';
    foreach (knbd_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="knbd-base-share">' . $html . '</p>' : '';
}

function knbd_shell_foot_bottom(): string
{
    return '<div class="knbd-base-bottom"><p class="knbd-base-wording">© ' . esc_html(knbd_today('Y') . ' ' . knbd_brand() . '. ' . knbd_design('footer_note')) . '</p>'
        . '<nav class="knbd-base-lawful" aria-label="Chính sách">' . knbd_menu_links('legal') . '</nav>'
        . '<a class="knbd-base-grow" href="#main" aria-label="Lên đầu trang">' . knbd_icon('up') . '</a></div>';
}

function knbd_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = knbd_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(knbd_url($key)) . '" class="' . trim(($key === 'stream' ? 'knbd-has-live' : '') . ($on ? ' knbd-has-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . knbd_icon(KNBD_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="knbd-dockbar" aria-label="Lối tắt">' . $html . '<button type="button" class="knbd-dropdown-togglebox" aria-controls="knbd-siding" aria-expanded="false">' . knbd_icon('menu') . '<span>Menu</span></button></nav>';
}
