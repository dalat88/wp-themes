<?php
defined('ABSPATH') || exit;

function gost_shell_toggle(): string
{
    return '<button class="gost-iconbtn gost-navlist-togglebox" type="button" aria-controls="gost-strip" aria-expanded="false" aria-label="Mở menu">' . gost_icon('menu') . '</button>';
}

function gost_shell_find(): string
{
    return '<form class="gost-lookup" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . gost_icon('search')
        . '<label class="screen-reader-text" for="gost-q">Tìm kiếm</label>'
        . '<input id="gost-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="gost-recommend" aria-expanded="false" data-suggest>'
        . '<div class="gost-recommend" id="gost-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function gost_shell_tools(): string
{
    $html = '<button class="gost-iconbtn gost-apex-modality" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . gost_icon('moon') . gost_icon('sun') . '</button>';
    return '<div class="gost-apex-toolkit">' . $html . gost_member_button() . '</div>';
}

function gost_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' gost-may-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (gost_menu('main') as $item) {
        $main .= $link($item, 'gost-strip-jump') . gost_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (gost_menu_view($item['url']) === 'stream' ? '<i class="gost-point" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'gost-strip-jump gost-strip-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (gost_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (gost_featured() as $id => $l) {
        $cups .= '<a class="gost-strip-cup' . ($here === $id ? ' gost-may-current' : '') . '" href="' . esc_url(gost_league_url($l)) . '"><span class="gost-strip-clubmark">' . gost_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = gost_menu_links('top');
    return '<aside class="gost-strip" id="gost-strip" aria-label="Điều hướng"><div class="gost-strip-capline">' . gost_logo('gost-strip-crestmark')
        . '<button class="gost-iconbtn gost-strip-dismiss" type="button" data-drawer-close aria-label="Đóng menu">' . gost_icon('close') . '</button></div>'
        . '<div class="gost-strip-slider"><nav class="gost-strip-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="gost-strip-partbox" aria-labelledby="gost-rail-cups"><h2 class="gost-strip-legend" id="gost-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="gost-strip-partbox gost-strip-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="gost-strip-plinth"><button class="gost-daynight" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . gost_icon('moon') . gost_icon('sun')
        . '<span class="gost-daynight-dark">Giao diện tối</span><span class="gost-daynight-light">Giao diện sáng</span></button><span class="gost-strip-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="gost-screenlayer" data-drawer-close aria-hidden="true"></div>';
}

function gost_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (gost_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? gost_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="gost-plinth-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function gost_shell_social(): string
{
    $html = '';
    foreach (gost_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="gost-plinth-community">' . $html . '</p>' : '';
}

function gost_shell_foot_bottom(): string
{
    return '<div class="gost-plinth-bottom"><p class="gost-plinth-prose">© ' . esc_html(gost_today('Y') . ' ' . gost_brand() . '. ' . gost_design('footer_note')) . '</p>'
        . '<nav class="gost-plinth-terms" aria-label="Chính sách">' . gost_menu_links('legal') . '</nav>'
        . '<a class="gost-plinth-higher" href="#main" aria-label="Lên đầu trang">' . gost_icon('up') . '</a></div>';
}

function gost_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = gost_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(gost_url($key)) . '" class="' . trim(($key === 'stream' ? 'gost-may-live' : '') . ($on ? ' gost-may-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . gost_icon(GOST_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="gost-bottomnav" aria-label="Lối tắt">' . $html . '<button type="button" class="gost-navlist-togglebox" aria-controls="gost-strip" aria-expanded="false">' . gost_icon('menu') . '<span>Menu</span></button></nav>';
}
