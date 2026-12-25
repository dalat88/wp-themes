<?php
defined('ABSPATH') || exit;

function bznh_shell_bar(): string
{
    return '<div class="bznh-ledge"><div class="bznh-ledge-inner"><span class="bznh-ledge-thisday">' . esc_html(bznh_date_label(bznh_today())) . ' · GMT+7</span><nav class="bznh-ledge-jumps" aria-label="Liên kết nhanh">' . bznh_menu_links('top') . '</nav></div></div>';
}

function bznh_shell_leagues(): string
{
    $here = (int) (bznh_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (bznh_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(bznh_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . bznh_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="bznh-cups" aria-label="Giải đấu hàng đầu"><div class="bznh-cups-inner">' . $html . '</div></nav>';
}

function bznh_shell_toggle(): string
{
    return '<button class="bznh-roundbtn bznh-navlist-swapbtn" type="button" aria-controls="bznh-bench" aria-expanded="false" aria-label="Mở menu">' . bznh_icon('menu') . '</button>';
}

function bznh_shell_find(): string
{
    return '<form class="bznh-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . bznh_icon('search')
        . '<label class="screen-reader-text" for="bznh-q">Tìm kiếm</label>'
        . '<input id="bznh-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="bznh-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="bznh-relatedbox" id="bznh-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function bznh_shell_tools(): string
{
    $html = '<button class="bznh-roundbtn bznh-summit-method" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bznh_icon('moon') . bznh_icon('sun') . '</button>';
    return '<div class="bznh-summit-toolkit">' . $html . bznh_member_button() . '</div>';
}

function bznh_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' bznh-when-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (bznh_menu('main') as $item) {
        $main .= $link($item, 'bznh-bench-hyperlink') . bznh_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (bznh_menu_view($item['url']) === 'stream' ? '<i class="bznh-spot" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'bznh-bench-hyperlink bznh-bench-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (bznh_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (bznh_featured() as $id => $l) {
        $cups .= '<a class="bznh-bench-cup' . ($here === $id ? ' bznh-when-current' : '') . '" href="' . esc_url(bznh_league_url($l)) . '"><span class="bznh-bench-insignia">' . bznh_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = bznh_menu_links('top');
    return '<aside class="bznh-bench" id="bznh-bench" aria-label="Điều hướng"><div class="bznh-bench-topline">' . bznh_logo('bznh-bench-crestmark')
        . '<button class="bznh-roundbtn bznh-bench-closing" type="button" data-drawer-close aria-label="Đóng menu">' . bznh_icon('close') . '</button></div>'
        . '<div class="bznh-bench-overflow"><nav class="bznh-bench-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="bznh-bench-chapter" aria-labelledby="bznh-rail-cups"><h2 class="bznh-bench-lettering" id="bznh-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="bznh-bench-chapter bznh-bench-facts" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="bznh-bench-tailend"><button class="bznh-themebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bznh_icon('moon') . bznh_icon('sun')
        . '<span class="bznh-themebtn-dark">Giao diện tối</span><span class="bznh-themebtn-light">Giao diện sáng</span></button><span class="bznh-bench-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="bznh-mask" data-drawer-close aria-hidden="true"></div>';
}

function bznh_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (bznh_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? bznh_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="bznh-tailend-column" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function bznh_shell_social(): string
{
    $html = '';
    foreach (bznh_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="bznh-tailend-contacts">' . $html . '</p>' : '';
}

function bznh_shell_foot_bottom(): string
{
    return '<div class="bznh-tailend-bottom"><p class="bznh-tailend-prose">© ' . esc_html(bznh_today('Y') . ' ' . bznh_brand() . '. ' . bznh_design('footer_note')) . '</p>'
        . '<nav class="bznh-tailend-terms" aria-label="Chính sách">' . bznh_menu_links('legal') . '</nav>'
        . '<a class="bznh-tailend-rise" href="#main" aria-label="Lên đầu trang">' . bznh_icon('up') . '</a></div>';
}

function bznh_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = bznh_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(bznh_url($key)) . '" class="' . trim(($key === 'stream' ? 'bznh-when-live' : '') . ($on ? ' bznh-when-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . bznh_icon(BZNH_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="bznh-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="bznh-navlist-swapbtn" aria-controls="bznh-bench" aria-expanded="false">' . bznh_icon('menu') . '<span>Menu</span></button></nav>';
}
