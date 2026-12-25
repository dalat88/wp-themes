<?php
defined('ABSPATH') || exit;

function utmw_shell_toggle(): string
{
    return '<button class="utmw-roundbtn utmw-dropdown-switchbtn" type="button" aria-controls="utmw-siding" aria-expanded="false" aria-label="Mở menu">' . utmw_icon('menu') . '</button>';
}

function utmw_shell_find(): string
{
    return '<form class="utmw-searchbox" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . utmw_icon('search')
        . '<label class="screen-reader-text" for="utmw-q">Tìm kiếm</label>'
        . '<input id="utmw-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="utmw-recommend" aria-expanded="false" data-suggest>'
        . '<div class="utmw-recommend" id="utmw-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function utmw_shell_tools(): string
{
    $html = '<button class="utmw-roundbtn utmw-apex-kind" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . utmw_icon('moon') . utmw_icon('sun') . '</button>';
    return '<div class="utmw-apex-gear">' . $html . utmw_member_button() . '</div>';
}

function utmw_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' utmw-may-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (utmw_menu('main') as $item) {
        $main .= $link($item, 'utmw-siding-anchor') . utmw_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (utmw_menu_view($item['url']) === 'stream' ? '<i class="utmw-blip" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'utmw-siding-anchor utmw-siding-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (utmw_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (utmw_featured() as $id => $l) {
        $cups .= '<a class="utmw-siding-cup' . ($here === $id ? ' utmw-may-current' : '') . '" href="' . esc_url(utmw_league_url($l)) . '"><span class="utmw-siding-coat">' . utmw_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = utmw_menu_links('top');
    return '<aside class="utmw-siding" id="utmw-siding" aria-label="Điều hướng"><div class="utmw-siding-titlebar">' . utmw_logo('utmw-siding-badge')
        . '<button class="utmw-roundbtn utmw-siding-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . utmw_icon('close') . '</button></div>'
        . '<div class="utmw-siding-overflow"><nav class="utmw-siding-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="utmw-siding-section" aria-labelledby="utmw-rail-cups"><h2 class="utmw-siding-tagtext" id="utmw-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="utmw-siding-section utmw-siding-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="utmw-siding-bottomline"><button class="utmw-lampbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . utmw_icon('moon') . utmw_icon('sun')
        . '<span class="utmw-lampbtn-dark">Giao diện tối</span><span class="utmw-lampbtn-light">Giao diện sáng</span></button><span class="utmw-siding-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="utmw-mask" data-drawer-close aria-hidden="true"></div>';
}

function utmw_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (utmw_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? utmw_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="utmw-bottomline-colbox" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function utmw_shell_social(): string
{
    $html = '';
    foreach (utmw_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="utmw-bottomline-community">' . $html . '</p>' : '';
}

function utmw_shell_foot_bottom(): string
{
    return '<div class="utmw-bottomline-bottom"><p class="utmw-bottomline-prose">© ' . esc_html(utmw_today('Y') . ' ' . utmw_brand() . '. ' . utmw_design('footer_note')) . '</p>'
        . '<nav class="utmw-bottomline-lawbox" aria-label="Chính sách">' . utmw_menu_links('legal') . '</nav>'
        . '<a class="utmw-bottomline-grow" href="#main" aria-label="Lên đầu trang">' . utmw_icon('up') . '</a></div>';
}

function utmw_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = utmw_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(utmw_url($key)) . '" class="' . trim(($key === 'stream' ? 'utmw-may-live' : '') . ($on ? ' utmw-may-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . utmw_icon(UTMW_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="utmw-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="utmw-dropdown-switchbtn" aria-controls="utmw-siding" aria-expanded="false">' . utmw_icon('menu') . '<span>Menu</span></button></nav>';
}
