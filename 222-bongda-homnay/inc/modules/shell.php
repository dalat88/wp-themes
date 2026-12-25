<?php
defined('ABSPATH') || exit;

function bdhn_shell_bar(): string
{
    return '<div class="bdhn-ledge"><div class="bdhn-ledge-inset"><span class="bdhn-ledge-dayone">' . esc_html(bdhn_date_label(bdhn_today())) . ' · GMT+7</span><nav class="bdhn-ledge-pointers" aria-label="Liên kết nhanh">' . bdhn_menu_links('top') . '</nav></div></div>';
}

function bdhn_shell_leagues(): string
{
    $here = (int) (bdhn_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (bdhn_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(bdhn_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . bdhn_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="bdhn-cups" aria-label="Giải đấu hàng đầu"><div class="bdhn-cups-inset">' . $html . '</div></nav>';
}

function bdhn_shell_toggle(): string
{
    return '<button class="bdhn-iconbtn bdhn-navlist-swapbtn" type="button" aria-controls="bdhn-sidestrip" aria-expanded="false" aria-label="Mở menu">' . bdhn_icon('menu') . '</button>';
}

function bdhn_shell_find(): string
{
    return '<form class="bdhn-lookup" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . bdhn_icon('search')
        . '<label class="screen-reader-text" for="bdhn-q">Tìm kiếm</label>'
        . '<input id="bdhn-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="bdhn-propose" aria-expanded="false" data-suggest>'
        . '<div class="bdhn-propose" id="bdhn-propose" role="region" aria-live="polite" hidden></div></form>';
}

function bdhn_shell_tools(): string
{
    $html = '<button class="bdhn-iconbtn bdhn-summit-kind" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bdhn_icon('moon') . bdhn_icon('sun') . '</button>';
    return '<div class="bdhn-summit-gear">' . $html . bdhn_member_button() . '</div>';
}

function bdhn_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' bdhn-at-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (bdhn_menu('main') as $item) {
        $main .= $link($item, 'bdhn-sidestrip-url') . bdhn_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (bdhn_menu_view($item['url']) === 'stream' ? '<i class="bdhn-speck" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'bdhn-sidestrip-url bdhn-sidestrip-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (bdhn_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (bdhn_featured() as $id => $l) {
        $cups .= '<a class="bdhn-sidestrip-cup' . ($here === $id ? ' bdhn-at-current' : '') . '" href="' . esc_url(bdhn_league_url($l)) . '"><span class="bdhn-sidestrip-teamlogo">' . bdhn_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = bdhn_menu_links('top');
    return '<aside class="bdhn-sidestrip" id="bdhn-sidestrip" aria-label="Điều hướng"><div class="bdhn-sidestrip-header">' . bdhn_logo('bdhn-sidestrip-crestmark')
        . '<button class="bdhn-iconbtn bdhn-sidestrip-exit" type="button" data-drawer-close aria-label="Đóng menu">' . bdhn_icon('close') . '</button></div>'
        . '<div class="bdhn-sidestrip-overflow"><nav class="bdhn-sidestrip-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="bdhn-sidestrip-partbox" aria-labelledby="bdhn-rail-cups"><h2 class="bdhn-sidestrip-lettering" id="bdhn-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="bdhn-sidestrip-partbox bdhn-sidestrip-facts" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="bdhn-sidestrip-basement"><button class="bdhn-lightbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bdhn_icon('moon') . bdhn_icon('sun')
        . '<span class="bdhn-lightbtn-dark">Giao diện tối</span><span class="bdhn-lightbtn-light">Giao diện sáng</span></button><span class="bdhn-sidestrip-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="bdhn-mask" data-drawer-close aria-hidden="true"></div>';
}

function bdhn_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (bdhn_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? bdhn_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="bdhn-basement-lane" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function bdhn_shell_social(): string
{
    $html = '';
    foreach (bdhn_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="bdhn-basement-share">' . $html . '</p>' : '';
}

function bdhn_shell_foot_bottom(): string
{
    return '<div class="bdhn-basement-bottom"><p class="bdhn-basement-content">© ' . esc_html(bdhn_today('Y') . ' ' . bdhn_brand() . '. ' . bdhn_design('footer_note')) . '</p>'
        . '<nav class="bdhn-basement-terms" aria-label="Chính sách">' . bdhn_menu_links('legal') . '</nav>'
        . '<a class="bdhn-basement-higher" href="#main" aria-label="Lên đầu trang">' . bdhn_icon('up') . '</a></div>';
}

function bdhn_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = bdhn_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(bdhn_url($key)) . '" class="' . trim(($key === 'stream' ? 'bdhn-at-live' : '') . ($on ? ' bdhn-at-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . bdhn_icon(BDHN_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="bdhn-thumbbar" aria-label="Lối tắt">' . $html . '<button type="button" class="bdhn-navlist-swapbtn" aria-controls="bdhn-sidestrip" aria-expanded="false">' . bdhn_icon('menu') . '<span>Menu</span></button></nav>';
}
