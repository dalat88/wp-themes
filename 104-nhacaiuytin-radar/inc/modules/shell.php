<?php
defined('ABSPATH') || exit;

function utra_shell_toggle(): string
{
    return '<button class="utra-minibtn utra-dropdown-swapbtn" type="button" aria-controls="utra-column" aria-expanded="false" aria-label="Mở menu">' . utra_icon('menu') . '</button>';
}

function utra_shell_find(): string
{
    return '<form class="utra-search" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . utra_icon('search')
        . '<label class="screen-reader-text" for="utra-q">Tìm kiếm</label>'
        . '<input id="utra-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="utra-recommend" aria-expanded="false" data-suggest>'
        . '<div class="utra-recommend" id="utra-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function utra_shell_tools(): string
{
    $html = '<button class="utra-minibtn utra-apex-modality" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . utra_icon('moon') . utra_icon('sun') . '</button>';
    return '<div class="utra-apex-toolkit">' . $html . utra_member_button() . '</div>';
}

function utra_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' utra-when-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (utra_menu('main') as $item) {
        $main .= $link($item, 'utra-column-hyperlink') . utra_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (utra_menu_view($item['url']) === 'stream' ? '<i class="utra-pin" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'utra-column-hyperlink utra-column-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (utra_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (utra_featured() as $id => $l) {
        $cups .= '<a class="utra-column-cup' . ($here === $id ? ' utra-when-current' : '') . '" href="' . esc_url(utra_league_url($l)) . '"><span class="utra-column-badge">' . utra_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = utra_menu_links('top');
    return '<aside class="utra-column" id="utra-column" aria-label="Điều hướng"><div class="utra-column-lintel">' . utra_logo('utra-column-trademark')
        . '<button class="utra-minibtn utra-column-closing" type="button" data-drawer-close aria-label="Đóng menu">' . utra_icon('close') . '</button></div>'
        . '<div class="utra-column-scroller"><nav class="utra-column-pilot" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="utra-column-section" aria-labelledby="utra-rail-cups"><h2 class="utra-column-tagtext" id="utra-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="utra-column-section utra-column-details" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="utra-column-ending"><button class="utra-skinbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . utra_icon('moon') . utra_icon('sun')
        . '<span class="utra-skinbtn-dark">Giao diện tối</span><span class="utra-skinbtn-light">Giao diện sáng</span></button><span class="utra-column-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="utra-shadebox" data-drawer-close aria-hidden="true"></div>';
}

function utra_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (utra_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? utra_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="utra-ending-lane" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function utra_shell_social(): string
{
    $html = '';
    foreach (utra_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="utra-ending-networks">' . $html . '</p>' : '';
}

function utra_shell_foot_bottom(): string
{
    return '<div class="utra-ending-bottom"><p class="utra-ending-wording">© ' . esc_html(utra_today('Y') . ' ' . utra_brand() . '. ' . utra_design('footer_note')) . '</p>'
        . '<nav class="utra-ending-policy" aria-label="Chính sách">' . utra_menu_links('legal') . '</nav>'
        . '<a class="utra-ending-ascend" href="#main" aria-label="Lên đầu trang">' . utra_icon('up') . '</a></div>';
}

function utra_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = utra_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(utra_url($key)) . '" class="' . trim(($key === 'stream' ? 'utra-when-live' : '') . ($on ? ' utra-when-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . utra_icon(UTRA_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="utra-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="utra-dropdown-swapbtn" aria-controls="utra-column" aria-expanded="false">' . utra_icon('menu') . '<span>Menu</span></button></nav>';
}
