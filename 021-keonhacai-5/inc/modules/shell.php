<?php
defined('ABSPATH') || exit;

function kna_shell_toggle(): string
{
    return '<button class="kna-tinybtn kna-navlist-swapbtn" type="button" aria-controls="kna-sidecol" aria-expanded="false" aria-label="Mở menu">' . kna_icon('menu') . '</button>';
}

function kna_shell_find(): string
{
    return '<form class="kna-search" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . kna_icon('search')
        . '<label class="screen-reader-text" for="kna-q">Tìm kiếm</label>'
        . '<input id="kna-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="kna-recommend" aria-expanded="false" data-suggest>'
        . '<div class="kna-recommend" id="kna-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function kna_shell_tools(): string
{
    $html = '<button class="kna-tinybtn kna-upper-setup" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kna_icon('moon') . kna_icon('sun') . '</button>';
    return '<div class="kna-upper-toolbar">' . $html . kna_member_button() . '</div>';
}

function kna_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' kna-when-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (kna_menu('main') as $item) {
        $main .= $link($item, 'kna-sidecol-anchor') . kna_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (kna_menu_view($item['url']) === 'stream' ? '<i class="kna-point" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'kna-sidecol-anchor kna-sidecol-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (kna_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (kna_featured() as $id => $l) {
        $cups .= '<a class="kna-sidecol-cup' . ($here === $id ? ' kna-when-current' : '') . '" href="' . esc_url(kna_league_url($l)) . '"><span class="kna-sidecol-clubmark">' . kna_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = kna_menu_links('top');
    return '<aside class="kna-sidecol" id="kna-sidecol" aria-label="Điều hướng"><div class="kna-sidecol-titlebar">' . kna_logo('kna-sidecol-crestmark')
        . '<button class="kna-tinybtn kna-sidecol-dismiss" type="button" data-drawer-close aria-label="Đóng menu">' . kna_icon('close') . '</button></div>'
        . '<div class="kna-sidecol-slider"><nav class="kna-sidecol-compass" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="kna-sidecol-area" aria-labelledby="kna-rail-cups"><h2 class="kna-sidecol-namebox" id="kna-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="kna-sidecol-area kna-sidecol-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="kna-sidecol-plinth"><button class="kna-skinbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kna_icon('moon') . kna_icon('sun')
        . '<span class="kna-skinbtn-dark">Giao diện tối</span><span class="kna-skinbtn-light">Giao diện sáng</span></button><span class="kna-sidecol-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="kna-screenlayer" data-drawer-close aria-hidden="true"></div>';
}

function kna_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (kna_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? kna_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="kna-plinth-colbox" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function kna_shell_social(): string
{
    $html = '';
    foreach (kna_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="kna-plinth-networks">' . $html . '</p>' : '';
}

function kna_shell_foot_bottom(): string
{
    return '<div class="kna-plinth-bottom"><p class="kna-plinth-wording">© ' . esc_html(kna_today('Y') . ' ' . kna_brand() . '. ' . kna_design('footer_note')) . '</p>'
        . '<nav class="kna-plinth-terms" aria-label="Chính sách">' . kna_menu_links('legal') . '</nav>'
        . '<a class="kna-plinth-ascend" href="#main" aria-label="Lên đầu trang">' . kna_icon('up') . '</a></div>';
}

function kna_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = kna_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(kna_url($key)) . '" class="' . trim(($key === 'stream' ? 'kna-when-live' : '') . ($on ? ' kna-when-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . kna_icon(KNA_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="kna-mobilebar" aria-label="Lối tắt">' . $html . '<button type="button" class="kna-navlist-swapbtn" aria-controls="kna-sidecol" aria-expanded="false">' . kna_icon('menu') . '<span>Menu</span></button></nav>';
}
