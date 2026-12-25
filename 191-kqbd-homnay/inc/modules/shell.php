<?php
defined('ABSPATH') || exit;

function kzhn_shell_bar(): string
{
    return '<div class="kzhn-rod"><div class="kzhn-rod-inner"><span class="kzhn-rod-dayone">' . esc_html(kzhn_date_label(kzhn_today())) . ' · GMT+7</span><nav class="kzhn-rod-pointers" aria-label="Liên kết nhanh">' . kzhn_menu_links('top') . '</nav></div></div>';
}

function kzhn_shell_leagues(): string
{
    $here = (int) (kzhn_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (kzhn_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(kzhn_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . kzhn_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="kzhn-cups" aria-label="Giải đấu hàng đầu"><div class="kzhn-cups-inner">' . $html . '</div></nav>';
}

function kzhn_shell_toggle(): string
{
    return '<button class="kzhn-minibtn kzhn-commands-swapbtn" type="button" aria-controls="kzhn-gutter" aria-expanded="false" aria-label="Mở menu">' . kzhn_icon('menu') . '</button>';
}

function kzhn_shell_find(): string
{
    return '<form class="kzhn-search" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . kzhn_icon('search')
        . '<label class="screen-reader-text" for="kzhn-q">Tìm kiếm</label>'
        . '<input id="kzhn-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="kzhn-recommend" aria-expanded="false" data-suggest>'
        . '<div class="kzhn-recommend" id="kzhn-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function kzhn_shell_tools(): string
{
    $html = '<button class="kzhn-minibtn kzhn-high-manner" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kzhn_icon('moon') . kzhn_icon('sun') . '</button>';
    return '<div class="kzhn-high-gear">' . $html . kzhn_member_button() . '</div>';
}

function kzhn_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' kzhn-at-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (kzhn_menu('main') as $item) {
        $main .= $link($item, 'kzhn-gutter-path') . kzhn_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (kzhn_menu_view($item['url']) === 'stream' ? '<i class="kzhn-speck" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'kzhn-gutter-path kzhn-gutter-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (kzhn_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (kzhn_featured() as $id => $l) {
        $cups .= '<a class="kzhn-gutter-cup' . ($here === $id ? ' kzhn-at-current' : '') . '" href="' . esc_url(kzhn_league_url($l)) . '"><span class="kzhn-gutter-teamlogo">' . kzhn_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = kzhn_menu_links('top');
    return '<aside class="kzhn-gutter" id="kzhn-gutter" aria-label="Điều hướng"><div class="kzhn-gutter-toprow">' . kzhn_logo('kzhn-gutter-emblem')
        . '<button class="kzhn-minibtn kzhn-gutter-exit" type="button" data-drawer-close aria-label="Đóng menu">' . kzhn_icon('close') . '</button></div>'
        . '<div class="kzhn-gutter-glide"><nav class="kzhn-gutter-pilot" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="kzhn-gutter-area" aria-labelledby="kzhn-rail-cups"><h2 class="kzhn-gutter-legend" id="kzhn-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="kzhn-gutter-area kzhn-gutter-infobox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="kzhn-gutter-sole"><button class="kzhn-lightbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kzhn_icon('moon') . kzhn_icon('sun')
        . '<span class="kzhn-lightbtn-dark">Giao diện tối</span><span class="kzhn-lightbtn-light">Giao diện sáng</span></button><span class="kzhn-gutter-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="kzhn-shadebox" data-drawer-close aria-hidden="true"></div>';
}

function kzhn_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (kzhn_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? kzhn_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="kzhn-sole-stackcol" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function kzhn_shell_social(): string
{
    $html = '';
    foreach (kzhn_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="kzhn-sole-community">' . $html . '</p>' : '';
}

function kzhn_shell_foot_bottom(): string
{
    return '<div class="kzhn-sole-bottom"><p class="kzhn-sole-passage">© ' . esc_html(kzhn_today('Y') . ' ' . kzhn_brand() . '. ' . kzhn_design('footer_note')) . '</p>'
        . '<nav class="kzhn-sole-lawbox" aria-label="Chính sách">' . kzhn_menu_links('legal') . '</nav>'
        . '<a class="kzhn-sole-gain" href="#main" aria-label="Lên đầu trang">' . kzhn_icon('up') . '</a></div>';
}

function kzhn_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = kzhn_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(kzhn_url($key)) . '" class="' . trim(($key === 'stream' ? 'kzhn-at-live' : '') . ($on ? ' kzhn-at-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . kzhn_icon(KZHN_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="kzhn-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="kzhn-commands-swapbtn" aria-controls="kzhn-gutter" aria-expanded="false">' . kzhn_icon('menu') . '<span>Menu</span></button></nav>';
}
