<?php
defined('ABSPATH') || exit;

function bzar_shell_bar(): string
{
    return '<div class="bzar-rod"><div class="bzar-rod-inbox"><span class="bzar-rod-date">' . esc_html(bzar_date_label(bzar_today())) . ' · GMT+7</span><nav class="bzar-rod-pointers" aria-label="Liên kết nhanh">' . bzar_menu_links('top') . '</nav></div></div>';
}

function bzar_shell_leagues(): string
{
    $here = (int) (bzar_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (bzar_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(bzar_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . bzar_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="bzar-cups" aria-label="Giải đấu hàng đầu"><div class="bzar-cups-inbox">' . $html . '</div></nav>';
}

function bzar_shell_toggle(): string
{
    return '<button class="bzar-signbtn bzar-navlist-onoff" type="button" aria-controls="bzar-aisle" aria-expanded="false" aria-label="Mở menu">' . bzar_icon('menu') . '</button>';
}

function bzar_shell_find(): string
{
    return '<form class="bzar-lookup" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . bzar_icon('search')
        . '<label class="screen-reader-text" for="bzar-q">Tìm kiếm</label>'
        . '<input id="bzar-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="bzar-recommend" aria-expanded="false" data-suggest>'
        . '<div class="bzar-recommend" id="bzar-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function bzar_shell_tools(): string
{
    $html = '<button class="bzar-signbtn bzar-apex-method" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bzar_icon('moon') . bzar_icon('sun') . '</button>';
    return '<div class="bzar-apex-toolbar">' . $html . bzar_member_button() . '</div>';
}

function bzar_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' bzar-st-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (bzar_menu('main') as $item) {
        $main .= $link($item, 'bzar-aisle-hyperlink') . bzar_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (bzar_menu_view($item['url']) === 'stream' ? '<i class="bzar-point" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'bzar-aisle-hyperlink bzar-aisle-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (bzar_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (bzar_featured() as $id => $l) {
        $cups .= '<a class="bzar-aisle-cup' . ($here === $id ? ' bzar-st-current' : '') . '" href="' . esc_url(bzar_league_url($l)) . '"><span class="bzar-aisle-teamlogo">' . bzar_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = bzar_menu_links('top');
    return '<aside class="bzar-aisle" id="bzar-aisle" aria-label="Điều hướng"><div class="bzar-aisle-titlebar">' . bzar_logo('bzar-aisle-logotype')
        . '<button class="bzar-signbtn bzar-aisle-closing" type="button" data-drawer-close aria-label="Đóng menu">' . bzar_icon('close') . '</button></div>'
        . '<div class="bzar-aisle-overflow"><nav class="bzar-aisle-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="bzar-aisle-area" aria-labelledby="bzar-rail-cups"><h2 class="bzar-aisle-legend" id="bzar-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="bzar-aisle-area bzar-aisle-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="bzar-aisle-floor"><button class="bzar-skinbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bzar_icon('moon') . bzar_icon('sun')
        . '<span class="bzar-skinbtn-dark">Giao diện tối</span><span class="bzar-skinbtn-light">Giao diện sáng</span></button><span class="bzar-aisle-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="bzar-mask" data-drawer-close aria-hidden="true"></div>';
}

function bzar_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (bzar_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? bzar_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="bzar-floor-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function bzar_shell_social(): string
{
    $html = '';
    foreach (bzar_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="bzar-floor-sociallinks">' . $html . '</p>' : '';
}

function bzar_shell_foot_bottom(): string
{
    return '<div class="bzar-floor-bottom"><p class="bzar-floor-wording">© ' . esc_html(bzar_today('Y') . ' ' . bzar_brand() . '. ' . bzar_design('footer_note')) . '</p>'
        . '<nav class="bzar-floor-terms" aria-label="Chính sách">' . bzar_menu_links('legal') . '</nav>'
        . '<a class="bzar-floor-climb" href="#main" aria-label="Lên đầu trang">' . bzar_icon('up') . '</a></div>';
}

function bzar_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = bzar_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(bzar_url($key)) . '" class="' . trim(($key === 'stream' ? 'bzar-st-live' : '') . ($on ? ' bzar-st-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . bzar_icon(BZAR_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="bzar-dockbar" aria-label="Lối tắt">' . $html . '<button type="button" class="bzar-navlist-onoff" aria-controls="bzar-aisle" aria-expanded="false">' . bzar_icon('menu') . '<span>Menu</span></button></nav>';
}
