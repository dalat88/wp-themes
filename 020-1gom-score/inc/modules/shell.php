<?php
defined('ABSPATH') || exit;

function gosc_shell_toggle(): string
{
    return '<button class="gosc-tinybtn gosc-choices-togglebox" type="button" aria-controls="gosc-siding" aria-expanded="false" aria-label="Mở menu">' . gosc_icon('menu') . '</button>';
}

function gosc_shell_find(): string
{
    return '<form class="gosc-search" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . gosc_icon('search')
        . '<label class="screen-reader-text" for="gosc-q">Tìm kiếm</label>'
        . '<input id="gosc-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="gosc-recommend" aria-expanded="false" data-suggest>'
        . '<div class="gosc-recommend" id="gosc-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function gosc_shell_tools(): string
{
    $html = '<button class="gosc-tinybtn gosc-upper-style" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . gosc_icon('moon') . gosc_icon('sun') . '</button>';
    return '<div class="gosc-upper-gear">' . $html . gosc_member_button() . '</div>';
}

function gosc_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' gosc-sta-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (gosc_menu('main') as $item) {
        $main .= $link($item, 'gosc-siding-path') . gosc_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (gosc_menu_view($item['url']) === 'stream' ? '<i class="gosc-blip" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'gosc-siding-path gosc-siding-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (gosc_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (gosc_featured() as $id => $l) {
        $cups .= '<a class="gosc-siding-cup' . ($here === $id ? ' gosc-sta-current' : '') . '" href="' . esc_url(gosc_league_url($l)) . '"><span class="gosc-siding-shield">' . gosc_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = gosc_menu_links('top');
    return '<aside class="gosc-siding" id="gosc-siding" aria-label="Điều hướng"><div class="gosc-siding-toprow">' . gosc_logo('gosc-siding-logotype')
        . '<button class="gosc-tinybtn gosc-siding-exit" type="button" data-drawer-close aria-label="Đóng menu">' . gosc_icon('close') . '</button></div>'
        . '<div class="gosc-siding-slider"><nav class="gosc-siding-compass" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="gosc-siding-chapter" aria-labelledby="gosc-rail-cups"><h2 class="gosc-siding-titlebit" id="gosc-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="gosc-siding-chapter gosc-siding-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="gosc-siding-sole"><button class="gosc-tonebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . gosc_icon('moon') . gosc_icon('sun')
        . '<span class="gosc-tonebtn-dark">Giao diện tối</span><span class="gosc-tonebtn-light">Giao diện sáng</span></button><span class="gosc-siding-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="gosc-mask" data-drawer-close aria-hidden="true"></div>';
}

function gosc_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (gosc_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? gosc_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="gosc-sole-stackcol" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function gosc_shell_social(): string
{
    $html = '';
    foreach (gosc_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="gosc-sole-sociallinks">' . $html . '</p>' : '';
}

function gosc_shell_foot_bottom(): string
{
    return '<div class="gosc-sole-bottom"><p class="gosc-sole-content">© ' . esc_html(gosc_today('Y') . ' ' . gosc_brand() . '. ' . gosc_design('footer_note')) . '</p>'
        . '<nav class="gosc-sole-terms" aria-label="Chính sách">' . gosc_menu_links('legal') . '</nav>'
        . '<a class="gosc-sole-higher" href="#main" aria-label="Lên đầu trang">' . gosc_icon('up') . '</a></div>';
}

function gosc_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = gosc_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(gosc_url($key)) . '" class="' . trim(($key === 'stream' ? 'gosc-sta-live' : '') . ($on ? ' gosc-sta-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . gosc_icon(GOSC_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="gosc-bottomnav" aria-label="Lối tắt">' . $html . '<button type="button" class="gosc-choices-togglebox" aria-controls="gosc-siding" aria-expanded="false">' . gosc_icon('menu') . '<span>Menu</span></button></nav>';
}
