<?php
defined('ABSPATH') || exit;

function kzcn_shell_bar(): string
{
    return '<div class="kzcn-rod"><div class="kzcn-rod-inset"><span class="kzcn-rod-daybox">' . esc_html(kzcn_date_label(kzcn_today())) . ' · GMT+7</span><nav class="kzcn-rod-shortcuts" aria-label="Liên kết nhanh">' . kzcn_menu_links('top') . '</nav></div></div>';
}

function kzcn_shell_leagues(): string
{
    $here = (int) (kzcn_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (kzcn_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(kzcn_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . kzcn_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="kzcn-cups" aria-label="Giải đấu hàng đầu"><div class="kzcn-cups-inset">' . $html . '</div></nav>';
}

function kzcn_shell_toggle(): string
{
    return '<button class="kzcn-iconbtn kzcn-dropdown-togglebox" type="button" aria-controls="kzcn-bench" aria-expanded="false" aria-label="Mở menu">' . kzcn_icon('menu') . '</button>';
}

function kzcn_shell_find(): string
{
    return '<form class="kzcn-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . kzcn_icon('search')
        . '<label class="screen-reader-text" for="kzcn-q">Tìm kiếm</label>'
        . '<input id="kzcn-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="kzcn-propose" aria-expanded="false" data-suggest>'
        . '<div class="kzcn-propose" id="kzcn-propose" role="region" aria-live="polite" hidden></div></form>';
}

function kzcn_shell_tools(): string
{
    $html = '<button class="kzcn-iconbtn kzcn-summit-modality" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kzcn_icon('moon') . kzcn_icon('sun') . '</button>';
    return '<div class="kzcn-summit-toolkit">' . $html . kzcn_member_button() . '</div>';
}

function kzcn_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' kzcn-by-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (kzcn_menu('main') as $item) {
        $main .= $link($item, 'kzcn-bench-anchor') . kzcn_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (kzcn_menu_view($item['url']) === 'stream' ? '<i class="kzcn-point" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'kzcn-bench-anchor kzcn-bench-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (kzcn_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (kzcn_featured() as $id => $l) {
        $cups .= '<a class="kzcn-bench-cup' . ($here === $id ? ' kzcn-by-current' : '') . '" href="' . esc_url(kzcn_league_url($l)) . '"><span class="kzcn-bench-badge">' . kzcn_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = kzcn_menu_links('top');
    return '<aside class="kzcn-bench" id="kzcn-bench" aria-label="Điều hướng"><div class="kzcn-bench-heading">' . kzcn_logo('kzcn-bench-emblem')
        . '<button class="kzcn-iconbtn kzcn-bench-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . kzcn_icon('close') . '</button></div>'
        . '<div class="kzcn-bench-slider"><nav class="kzcn-bench-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="kzcn-bench-area" aria-labelledby="kzcn-rail-cups"><h2 class="kzcn-bench-titlebit" id="kzcn-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="kzcn-bench-area kzcn-bench-infobox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="kzcn-bench-tailend"><button class="kzcn-themebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kzcn_icon('moon') . kzcn_icon('sun')
        . '<span class="kzcn-themebtn-dark">Giao diện tối</span><span class="kzcn-themebtn-light">Giao diện sáng</span></button><span class="kzcn-bench-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="kzcn-screenlayer" data-drawer-close aria-hidden="true"></div>';
}

function kzcn_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (kzcn_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? kzcn_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="kzcn-tailend-colbox" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function kzcn_shell_social(): string
{
    $html = '';
    foreach (kzcn_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="kzcn-tailend-sharebar">' . $html . '</p>' : '';
}

function kzcn_shell_foot_bottom(): string
{
    return '<div class="kzcn-tailend-bottom"><p class="kzcn-tailend-content">© ' . esc_html(kzcn_today('Y') . ' ' . kzcn_brand() . '. ' . kzcn_design('footer_note')) . '</p>'
        . '<nav class="kzcn-tailend-lawbox" aria-label="Chính sách">' . kzcn_menu_links('legal') . '</nav>'
        . '<a class="kzcn-tailend-ascend" href="#main" aria-label="Lên đầu trang">' . kzcn_icon('up') . '</a></div>';
}

function kzcn_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = kzcn_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(kzcn_url($key)) . '" class="' . trim(($key === 'stream' ? 'kzcn-by-live' : '') . ($on ? ' kzcn-by-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . kzcn_icon(KZCN_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="kzcn-bottombar" aria-label="Lối tắt">' . $html . '<button type="button" class="kzcn-dropdown-togglebox" aria-controls="kzcn-bench" aria-expanded="false">' . kzcn_icon('menu') . '<span>Menu</span></button></nav>';
}
