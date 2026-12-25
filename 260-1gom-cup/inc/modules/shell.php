<?php
defined('ABSPATH') || exit;

function gocu_shell_toggle(): string
{
    return '<button class="gocu-signbtn gocu-dropdown-togglebox" type="button" aria-controls="gocu-margins" aria-expanded="false" aria-label="Mở menu">' . gocu_icon('menu') . '</button>';
}

function gocu_shell_find(): string
{
    return '<form class="gocu-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . gocu_icon('search')
        . '<label class="screen-reader-text" for="gocu-q">Tìm kiếm</label>'
        . '<input id="gocu-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="gocu-recommend" aria-expanded="false" data-suggest>'
        . '<div class="gocu-recommend" id="gocu-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function gocu_shell_tools(): string
{
    $html = '<button class="gocu-signbtn gocu-high-style" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . gocu_icon('moon') . gocu_icon('sun') . '</button>';
    return '<div class="gocu-high-utilities">' . $html . gocu_member_button() . '</div>';
}

function gocu_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' gocu-be-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (gocu_menu('main') as $item) {
        $main .= $link($item, 'gocu-margins-anchor') . gocu_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (gocu_menu_view($item['url']) === 'stream' ? '<i class="gocu-speck" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'gocu-margins-anchor gocu-margins-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (gocu_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (gocu_featured() as $id => $l) {
        $cups .= '<a class="gocu-margins-cup' . ($here === $id ? ' gocu-be-current' : '') . '" href="' . esc_url(gocu_league_url($l)) . '"><span class="gocu-margins-coat">' . gocu_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = gocu_menu_links('top');
    return '<aside class="gocu-margins" id="gocu-margins" aria-label="Điều hướng"><div class="gocu-margins-heading">' . gocu_logo('gocu-margins-trademark')
        . '<button class="gocu-signbtn gocu-margins-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . gocu_icon('close') . '</button></div>'
        . '<div class="gocu-margins-overflow"><nav class="gocu-margins-pilot" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="gocu-margins-region" aria-labelledby="gocu-rail-cups"><h2 class="gocu-margins-caption" id="gocu-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="gocu-margins-region gocu-margins-facts" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="gocu-margins-basement"><button class="gocu-daynight" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . gocu_icon('moon') . gocu_icon('sun')
        . '<span class="gocu-daynight-dark">Giao diện tối</span><span class="gocu-daynight-light">Giao diện sáng</span></button><span class="gocu-margins-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="gocu-mask" data-drawer-close aria-hidden="true"></div>';
}

function gocu_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (gocu_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? gocu_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="gocu-basement-lane" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function gocu_shell_social(): string
{
    $html = '';
    foreach (gocu_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="gocu-basement-sharebar">' . $html . '</p>' : '';
}

function gocu_shell_foot_bottom(): string
{
    return '<div class="gocu-basement-bottom"><p class="gocu-basement-wording">© ' . esc_html(gocu_today('Y') . ' ' . gocu_brand() . '. ' . gocu_design('footer_note')) . '</p>'
        . '<nav class="gocu-basement-policy" aria-label="Chính sách">' . gocu_menu_links('legal') . '</nav>'
        . '<a class="gocu-basement-rise" href="#main" aria-label="Lên đầu trang">' . gocu_icon('up') . '</a></div>';
}

function gocu_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = gocu_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(gocu_url($key)) . '" class="' . trim(($key === 'stream' ? 'gocu-be-live' : '') . ($on ? ' gocu-be-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . gocu_icon(GOCU_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="gocu-thumbbar" aria-label="Lối tắt">' . $html . '<button type="button" class="gocu-dropdown-togglebox" aria-controls="gocu-margins" aria-expanded="false">' . gocu_icon('menu') . '<span>Menu</span></button></nav>';
}
