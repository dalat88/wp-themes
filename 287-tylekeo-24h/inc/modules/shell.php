<?php
defined('ABSPATH') || exit;

function tlh_shell_toggle(): string
{
    return '<button class="tlh-iconbtn tlh-dropdown-swapbtn" type="button" aria-controls="tlh-gutter" aria-expanded="false" aria-label="Mở menu">' . tlh_icon('menu') . '</button>';
}

function tlh_shell_find(): string
{
    return '<form class="tlh-discover" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . tlh_icon('search')
        . '<label class="screen-reader-text" for="tlh-q">Tìm kiếm</label>'
        . '<input id="tlh-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="tlh-propose" aria-expanded="false" data-suggest>'
        . '<div class="tlh-propose" id="tlh-propose" role="region" aria-live="polite" hidden></div></form>';
}

function tlh_shell_tools(): string
{
    $html = '<button class="tlh-iconbtn tlh-high-style" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . tlh_icon('moon') . tlh_icon('sun') . '</button>';
    return '<div class="tlh-high-gear">' . $html . tlh_member_button() . '</div>';
}

function tlh_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' tlh-as-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (tlh_menu('main') as $item) {
        $main .= $link($item, 'tlh-gutter-url') . tlh_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (tlh_menu_view($item['url']) === 'stream' ? '<i class="tlh-speck" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'tlh-gutter-url tlh-gutter-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (tlh_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (tlh_featured() as $id => $l) {
        $cups .= '<a class="tlh-gutter-cup' . ($here === $id ? ' tlh-as-current' : '') . '" href="' . esc_url(tlh_league_url($l)) . '"><span class="tlh-gutter-coat">' . tlh_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = tlh_menu_links('top');
    return '<aside class="tlh-gutter" id="tlh-gutter" aria-label="Điều hướng"><div class="tlh-gutter-masthead">' . tlh_logo('tlh-gutter-logotype')
        . '<button class="tlh-iconbtn tlh-gutter-shut" type="button" data-drawer-close aria-label="Đóng menu">' . tlh_icon('close') . '</button></div>'
        . '<div class="tlh-gutter-glide"><nav class="tlh-gutter-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="tlh-gutter-area" aria-labelledby="tlh-rail-cups"><h2 class="tlh-gutter-titlebit" id="tlh-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="tlh-gutter-area tlh-gutter-summary" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="tlh-gutter-floor"><button class="tlh-tonebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . tlh_icon('moon') . tlh_icon('sun')
        . '<span class="tlh-tonebtn-dark">Giao diện tối</span><span class="tlh-tonebtn-light">Giao diện sáng</span></button><span class="tlh-gutter-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="tlh-mask" data-drawer-close aria-hidden="true"></div>';
}

function tlh_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (tlh_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? tlh_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="tlh-floor-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function tlh_shell_social(): string
{
    $html = '';
    foreach (tlh_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="tlh-floor-share">' . $html . '</p>' : '';
}

function tlh_shell_foot_bottom(): string
{
    return '<div class="tlh-floor-bottom"><p class="tlh-floor-wording">© ' . esc_html(tlh_today('Y') . ' ' . tlh_brand() . '. ' . tlh_design('footer_note')) . '</p>'
        . '<nav class="tlh-floor-lawful" aria-label="Chính sách">' . tlh_menu_links('legal') . '</nav>'
        . '<a class="tlh-floor-gain" href="#main" aria-label="Lên đầu trang">' . tlh_icon('up') . '</a></div>';
}

function tlh_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = tlh_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(tlh_url($key)) . '" class="' . trim(($key === 'stream' ? 'tlh-as-live' : '') . ($on ? ' tlh-as-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . tlh_icon(TLH_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="tlh-dockbar" aria-label="Lối tắt">' . $html . '<button type="button" class="tlh-dropdown-swapbtn" aria-controls="tlh-gutter" aria-expanded="false">' . tlh_icon('menu') . '<span>Menu</span></button></nav>';
}
