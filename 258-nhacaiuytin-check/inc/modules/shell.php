<?php
defined('ABSPATH') || exit;

function ncc_shell_toggle(): string
{
    return '<button class="ncc-minibtn ncc-commands-swapbtn" type="button" aria-controls="ncc-column" aria-expanded="false" aria-label="Mở menu">' . ncc_icon('menu') . '</button>';
}

function ncc_shell_find(): string
{
    return '<form class="ncc-search" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . ncc_icon('search')
        . '<label class="screen-reader-text" for="ncc-q">Tìm kiếm</label>'
        . '<input id="ncc-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="ncc-related" aria-expanded="false" data-suggest>'
        . '<div class="ncc-related" id="ncc-related" role="region" aria-live="polite" hidden></div></form>';
}

function ncc_shell_tools(): string
{
    $html = '<button class="ncc-minibtn ncc-high-setup" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . ncc_icon('moon') . ncc_icon('sun') . '</button>';
    return '<div class="ncc-high-utilities">' . $html . ncc_member_button() . '</div>';
}

function ncc_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' ncc-by-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (ncc_menu('main') as $item) {
        $main .= $link($item, 'ncc-column-jump') . ncc_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (ncc_menu_view($item['url']) === 'stream' ? '<i class="ncc-pin" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'ncc-column-jump ncc-column-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (ncc_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (ncc_featured() as $id => $l) {
        $cups .= '<a class="ncc-column-cup' . ($here === $id ? ' ncc-by-current' : '') . '" href="' . esc_url(ncc_league_url($l)) . '"><span class="ncc-column-teamlogo">' . ncc_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = ncc_menu_links('top');
    return '<aside class="ncc-column" id="ncc-column" aria-label="Điều hướng"><div class="ncc-column-heading">' . ncc_logo('ncc-column-symbol')
        . '<button class="ncc-minibtn ncc-column-exit" type="button" data-drawer-close aria-label="Đóng menu">' . ncc_icon('close') . '</button></div>'
        . '<div class="ncc-column-slider"><nav class="ncc-column-compass" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="ncc-column-area" aria-labelledby="ncc-rail-cups"><h2 class="ncc-column-namebox" id="ncc-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="ncc-column-area ncc-column-summary" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="ncc-column-tailend"><button class="ncc-lampbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . ncc_icon('moon') . ncc_icon('sun')
        . '<span class="ncc-lampbtn-dark">Giao diện tối</span><span class="ncc-lampbtn-light">Giao diện sáng</span></button><span class="ncc-column-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="ncc-underlay" data-drawer-close aria-hidden="true"></div>';
}

function ncc_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (ncc_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? ncc_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="ncc-tailend-stackcol" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function ncc_shell_social(): string
{
    $html = '';
    foreach (ncc_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="ncc-tailend-share">' . $html . '</p>' : '';
}

function ncc_shell_foot_bottom(): string
{
    return '<div class="ncc-tailend-bottom"><p class="ncc-tailend-passage">© ' . esc_html(ncc_today('Y') . ' ' . ncc_brand() . '. ' . ncc_design('footer_note')) . '</p>'
        . '<nav class="ncc-tailend-lawful" aria-label="Chính sách">' . ncc_menu_links('legal') . '</nav>'
        . '<a class="ncc-tailend-climb" href="#main" aria-label="Lên đầu trang">' . ncc_icon('up') . '</a></div>';
}

function ncc_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = ncc_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(ncc_url($key)) . '" class="' . trim(($key === 'stream' ? 'ncc-by-live' : '') . ($on ? ' ncc-by-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . ncc_icon(NCC_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="ncc-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="ncc-commands-swapbtn" aria-controls="ncc-column" aria-expanded="false">' . ncc_icon('menu') . '<span>Menu</span></button></nav>';
}
