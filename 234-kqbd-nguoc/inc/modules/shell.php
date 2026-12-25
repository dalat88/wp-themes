<?php
defined('ABSPATH') || exit;

function kzng_shell_bar(): string
{
    return '<div class="kzng-ledge"><div class="kzng-ledge-inset"><span class="kzng-ledge-thisday">' . esc_html(kzng_date_label(kzng_today())) . ' · GMT+7</span><nav class="kzng-ledge-refs" aria-label="Liên kết nhanh">' . kzng_menu_links('top') . '</nav></div></div>';
}

function kzng_shell_leagues(): string
{
    $here = (int) (kzng_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (kzng_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(kzng_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . kzng_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="kzng-cups" aria-label="Giải đấu hàng đầu"><div class="kzng-cups-inset">' . $html . '</div></nav>';
}

function kzng_shell_toggle(): string
{
    return '<button class="kzng-glyphbtn kzng-menulist-flipbtn" type="button" aria-controls="kzng-lateral" aria-expanded="false" aria-label="Mở menu">' . kzng_icon('menu') . '</button>';
}

function kzng_shell_find(): string
{
    return '<form class="kzng-searchbox" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . kzng_icon('search')
        . '<label class="screen-reader-text" for="kzng-q">Tìm kiếm</label>'
        . '<input id="kzng-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="kzng-related" aria-expanded="false" data-suggest>'
        . '<div class="kzng-related" id="kzng-related" role="region" aria-live="polite" hidden></div></form>';
}

function kzng_shell_tools(): string
{
    $html = '<button class="kzng-glyphbtn kzng-summit-method" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kzng_icon('moon') . kzng_icon('sun') . '</button>';
    return '<div class="kzng-summit-gear">' . $html . kzng_member_button() . '</div>';
}

function kzng_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' kzng-be-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (kzng_menu('main') as $item) {
        $main .= $link($item, 'kzng-lateral-path') . kzng_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (kzng_menu_view($item['url']) === 'stream' ? '<i class="kzng-spot" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'kzng-lateral-path kzng-lateral-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (kzng_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (kzng_featured() as $id => $l) {
        $cups .= '<a class="kzng-lateral-cup' . ($here === $id ? ' kzng-be-current' : '') . '" href="' . esc_url(kzng_league_url($l)) . '"><span class="kzng-lateral-coat">' . kzng_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = kzng_menu_links('top');
    return '<aside class="kzng-lateral" id="kzng-lateral" aria-label="Điều hướng"><div class="kzng-lateral-topline">' . kzng_logo('kzng-lateral-trademark')
        . '<button class="kzng-glyphbtn kzng-lateral-shut" type="button" data-drawer-close aria-label="Đóng menu">' . kzng_icon('close') . '</button></div>'
        . '<div class="kzng-lateral-overflow"><nav class="kzng-lateral-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="kzng-lateral-region" aria-labelledby="kzng-rail-cups"><h2 class="kzng-lateral-tagtext" id="kzng-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="kzng-lateral-region kzng-lateral-data" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="kzng-lateral-bottomline"><button class="kzng-lampbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kzng_icon('moon') . kzng_icon('sun')
        . '<span class="kzng-lampbtn-dark">Giao diện tối</span><span class="kzng-lampbtn-light">Giao diện sáng</span></button><span class="kzng-lateral-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="kzng-shadebox" data-drawer-close aria-hidden="true"></div>';
}

function kzng_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (kzng_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? kzng_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="kzng-bottomline-colbox" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function kzng_shell_social(): string
{
    $html = '';
    foreach (kzng_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="kzng-bottomline-community">' . $html . '</p>' : '';
}

function kzng_shell_foot_bottom(): string
{
    return '<div class="kzng-bottomline-bottom"><p class="kzng-bottomline-prose">© ' . esc_html(kzng_today('Y') . ' ' . kzng_brand() . '. ' . kzng_design('footer_note')) . '</p>'
        . '<nav class="kzng-bottomline-lawbox" aria-label="Chính sách">' . kzng_menu_links('legal') . '</nav>'
        . '<a class="kzng-bottomline-rise" href="#main" aria-label="Lên đầu trang">' . kzng_icon('up') . '</a></div>';
}

function kzng_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = kzng_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(kzng_url($key)) . '" class="' . trim(($key === 'stream' ? 'kzng-be-live' : '') . ($on ? ' kzng-be-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . kzng_icon(KZNG_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="kzng-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="kzng-menulist-flipbtn" aria-controls="kzng-lateral" aria-expanded="false">' . kzng_icon('menu') . '<span>Menu</span></button></nav>';
}
