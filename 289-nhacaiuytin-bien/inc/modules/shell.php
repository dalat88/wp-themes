<?php
defined('ABSPATH') || exit;

function utbi_shell_toggle(): string
{
    return '<button class="utbi-roundbtn utbi-dropdown-flipbtn" type="button" aria-controls="utbi-balcony" aria-expanded="false" aria-label="Mở menu">' . utbi_icon('menu') . '</button>';
}

function utbi_shell_find(): string
{
    return '<form class="utbi-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . utbi_icon('search')
        . '<label class="screen-reader-text" for="utbi-q">Tìm kiếm</label>'
        . '<input id="utbi-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="utbi-recommend" aria-expanded="false" data-suggest>'
        . '<div class="utbi-recommend" id="utbi-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function utbi_shell_tools(): string
{
    $html = '<button class="utbi-roundbtn utbi-summit-setup" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . utbi_icon('moon') . utbi_icon('sun') . '</button>';
    return '<div class="utbi-summit-utilities">' . $html . utbi_member_button() . '</div>';
}

function utbi_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' utbi-as-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (utbi_menu('main') as $item) {
        $main .= $link($item, 'utbi-balcony-ref') . utbi_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (utbi_menu_view($item['url']) === 'stream' ? '<i class="utbi-bullet" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'utbi-balcony-ref utbi-balcony-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (utbi_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (utbi_featured() as $id => $l) {
        $cups .= '<a class="utbi-balcony-cup' . ($here === $id ? ' utbi-as-current' : '') . '" href="' . esc_url(utbi_league_url($l)) . '"><span class="utbi-balcony-coat">' . utbi_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = utbi_menu_links('top');
    return '<aside class="utbi-balcony" id="utbi-balcony" aria-label="Điều hướng"><div class="utbi-balcony-lintel">' . utbi_logo('utbi-balcony-crestmark')
        . '<button class="utbi-roundbtn utbi-balcony-dismiss" type="button" data-drawer-close aria-label="Đóng menu">' . utbi_icon('close') . '</button></div>'
        . '<div class="utbi-balcony-scroller"><nav class="utbi-balcony-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="utbi-balcony-chapter" aria-labelledby="utbi-rail-cups"><h2 class="utbi-balcony-titlebit" id="utbi-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="utbi-balcony-chapter utbi-balcony-facts" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="utbi-balcony-bottomline"><button class="utbi-tonebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . utbi_icon('moon') . utbi_icon('sun')
        . '<span class="utbi-tonebtn-dark">Giao diện tối</span><span class="utbi-tonebtn-light">Giao diện sáng</span></button><span class="utbi-balcony-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="utbi-screenlayer" data-drawer-close aria-hidden="true"></div>';
}

function utbi_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (utbi_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? utbi_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="utbi-bottomline-stackcol" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function utbi_shell_social(): string
{
    $html = '';
    foreach (utbi_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="utbi-bottomline-sharebar">' . $html . '</p>' : '';
}

function utbi_shell_foot_bottom(): string
{
    return '<div class="utbi-bottomline-bottom"><p class="utbi-bottomline-wording">© ' . esc_html(utbi_today('Y') . ' ' . utbi_brand() . '. ' . utbi_design('footer_note')) . '</p>'
        . '<nav class="utbi-bottomline-terms" aria-label="Chính sách">' . utbi_menu_links('legal') . '</nav>'
        . '<a class="utbi-bottomline-gain" href="#main" aria-label="Lên đầu trang">' . utbi_icon('up') . '</a></div>';
}

function utbi_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = utbi_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(utbi_url($key)) . '" class="' . trim(($key === 'stream' ? 'utbi-as-live' : '') . ($on ? ' utbi-as-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . utbi_icon(UTBI_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="utbi-bottombar" aria-label="Lối tắt">' . $html . '<button type="button" class="utbi-dropdown-flipbtn" aria-controls="utbi-balcony" aria-expanded="false">' . utbi_icon('menu') . '<span>Menu</span></button></nav>';
}
