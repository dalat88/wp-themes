<?php
defined('ABSPATH') || exit;

function gomx_shell_toggle(): string
{
    return '<button class="gomx-tinybtn gomx-dropdown-turnbtn" type="button" aria-controls="gomx-siding" aria-expanded="false" aria-label="Mở menu">' . gomx_icon('menu') . '</button>';
}

function gomx_shell_find(): string
{
    return '<form class="gomx-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . gomx_icon('search')
        . '<label class="screen-reader-text" for="gomx-q">Tìm kiếm</label>'
        . '<input id="gomx-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="gomx-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="gomx-relatedbox" id="gomx-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function gomx_shell_tools(): string
{
    $html = '<button class="gomx-tinybtn gomx-apex-method" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . gomx_icon('moon') . gomx_icon('sun') . '</button>';
    return '<div class="gomx-apex-utilities">' . $html . gomx_member_button() . '</div>';
}

function gomx_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' gomx-by-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (gomx_menu('main') as $item) {
        $main .= $link($item, 'gomx-siding-ref') . gomx_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (gomx_menu_view($item['url']) === 'stream' ? '<i class="gomx-pin" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'gomx-siding-ref gomx-siding-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (gomx_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (gomx_featured() as $id => $l) {
        $cups .= '<a class="gomx-siding-cup' . ($here === $id ? ' gomx-by-current' : '') . '" href="' . esc_url(gomx_league_url($l)) . '"><span class="gomx-siding-coat">' . gomx_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = gomx_menu_links('top');
    return '<aside class="gomx-siding" id="gomx-siding" aria-label="Điều hướng"><div class="gomx-siding-capline">' . gomx_logo('gomx-siding-trademark')
        . '<button class="gomx-tinybtn gomx-siding-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . gomx_icon('close') . '</button></div>'
        . '<div class="gomx-siding-glide"><nav class="gomx-siding-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="gomx-siding-region" aria-labelledby="gomx-rail-cups"><h2 class="gomx-siding-lettering" id="gomx-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="gomx-siding-region gomx-siding-summary" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="gomx-siding-sole"><button class="gomx-themebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . gomx_icon('moon') . gomx_icon('sun')
        . '<span class="gomx-themebtn-dark">Giao diện tối</span><span class="gomx-themebtn-light">Giao diện sáng</span></button><span class="gomx-siding-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="gomx-underlay" data-drawer-close aria-hidden="true"></div>';
}

function gomx_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (gomx_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? gomx_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="gomx-sole-pillar" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function gomx_shell_social(): string
{
    $html = '';
    foreach (gomx_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="gomx-sole-networks">' . $html . '</p>' : '';
}

function gomx_shell_foot_bottom(): string
{
    return '<div class="gomx-sole-bottom"><p class="gomx-sole-content">© ' . esc_html(gomx_today('Y') . ' ' . gomx_brand() . '. ' . gomx_design('footer_note')) . '</p>'
        . '<nav class="gomx-sole-policy" aria-label="Chính sách">' . gomx_menu_links('legal') . '</nav>'
        . '<a class="gomx-sole-ascend" href="#main" aria-label="Lên đầu trang">' . gomx_icon('up') . '</a></div>';
}

function gomx_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = gomx_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(gomx_url($key)) . '" class="' . trim(($key === 'stream' ? 'gomx-by-live' : '') . ($on ? ' gomx-by-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . gomx_icon(GOMX_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="gomx-bottombar" aria-label="Lối tắt">' . $html . '<button type="button" class="gomx-dropdown-turnbtn" aria-controls="gomx-siding" aria-expanded="false">' . gomx_icon('menu') . '<span>Menu</span></button></nav>';
}
