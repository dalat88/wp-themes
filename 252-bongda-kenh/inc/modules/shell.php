<?php
defined('ABSPATH') || exit;

function bzke_shell_bar(): string
{
    return '<div class="bzke-ledge"><div class="bzke-ledge-inset"><span class="bzke-ledge-daybox">' . esc_html(bzke_date_label(bzke_today())) . ' · GMT+7</span><nav class="bzke-ledge-anchors" aria-label="Liên kết nhanh">' . bzke_menu_links('top') . '</nav></div></div>';
}

function bzke_shell_leagues(): string
{
    $here = (int) (bzke_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (bzke_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(bzke_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . bzke_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="bzke-cups" aria-label="Giải đấu hàng đầu"><div class="bzke-cups-inset">' . $html . '</div></nav>';
}

function bzke_shell_toggle(): string
{
    return '<button class="bzke-iconbtn bzke-menubox-flipbtn" type="button" aria-controls="bzke-balcony" aria-expanded="false" aria-label="Mở menu">' . bzke_icon('menu') . '</button>';
}

function bzke_shell_find(): string
{
    return '<form class="bzke-search" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . bzke_icon('search')
        . '<label class="screen-reader-text" for="bzke-q">Tìm kiếm</label>'
        . '<input id="bzke-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="bzke-propose" aria-expanded="false" data-suggest>'
        . '<div class="bzke-propose" id="bzke-propose" role="region" aria-live="polite" hidden></div></form>';
}

function bzke_shell_tools(): string
{
    $html = '<button class="bzke-iconbtn bzke-summit-method" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bzke_icon('moon') . bzke_icon('sun') . '</button>';
    return '<div class="bzke-summit-toolbar">' . $html . bzke_member_button() . '</div>';
}

function bzke_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' bzke-so-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (bzke_menu('main') as $item) {
        $main .= $link($item, 'bzke-balcony-path') . bzke_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (bzke_menu_view($item['url']) === 'stream' ? '<i class="bzke-pin" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'bzke-balcony-path bzke-balcony-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (bzke_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (bzke_featured() as $id => $l) {
        $cups .= '<a class="bzke-balcony-cup' . ($here === $id ? ' bzke-so-current' : '') . '" href="' . esc_url(bzke_league_url($l)) . '"><span class="bzke-balcony-coat">' . bzke_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = bzke_menu_links('top');
    return '<aside class="bzke-balcony" id="bzke-balcony" aria-label="Điều hướng"><div class="bzke-balcony-heading">' . bzke_logo('bzke-balcony-symbol')
        . '<button class="bzke-iconbtn bzke-balcony-dismiss" type="button" data-drawer-close aria-label="Đóng menu">' . bzke_icon('close') . '</button></div>'
        . '<div class="bzke-balcony-slider"><nav class="bzke-balcony-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="bzke-balcony-sector" aria-labelledby="bzke-rail-cups"><h2 class="bzke-balcony-legend" id="bzke-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="bzke-balcony-sector bzke-balcony-details" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="bzke-balcony-tailend"><button class="bzke-tonebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bzke_icon('moon') . bzke_icon('sun')
        . '<span class="bzke-tonebtn-dark">Giao diện tối</span><span class="bzke-tonebtn-light">Giao diện sáng</span></button><span class="bzke-balcony-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="bzke-mask" data-drawer-close aria-hidden="true"></div>';
}

function bzke_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (bzke_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? bzke_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="bzke-tailend-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function bzke_shell_social(): string
{
    $html = '';
    foreach (bzke_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="bzke-tailend-sociallinks">' . $html . '</p>' : '';
}

function bzke_shell_foot_bottom(): string
{
    return '<div class="bzke-tailend-bottom"><p class="bzke-tailend-prose">© ' . esc_html(bzke_today('Y') . ' ' . bzke_brand() . '. ' . bzke_design('footer_note')) . '</p>'
        . '<nav class="bzke-tailend-lawful" aria-label="Chính sách">' . bzke_menu_links('legal') . '</nav>'
        . '<a class="bzke-tailend-climb" href="#main" aria-label="Lên đầu trang">' . bzke_icon('up') . '</a></div>';
}

function bzke_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = bzke_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(bzke_url($key)) . '" class="' . trim(($key === 'stream' ? 'bzke-so-live' : '') . ($on ? ' bzke-so-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . bzke_icon(BZKE_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="bzke-bottombar" aria-label="Lối tắt">' . $html . '<button type="button" class="bzke-menubox-flipbtn" aria-controls="bzke-balcony" aria-expanded="false">' . bzke_icon('menu') . '<span>Menu</span></button></nav>';
}
