<?php
defined('ABSPATH') || exit;

function kzhi_shell_bar(): string
{
    return '<div class="kzhi-plank"><div class="kzhi-plank-inset"><span class="kzhi-plank-daybox">' . esc_html(kzhi_date_label(kzhi_today())) . ' · GMT+7</span><nav class="kzhi-plank-refs" aria-label="Liên kết nhanh">' . kzhi_menu_links('top') . '</nav></div></div>';
}

function kzhi_shell_leagues(): string
{
    $here = (int) (kzhi_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (kzhi_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(kzhi_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . kzhi_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="kzhi-cups" aria-label="Giải đấu hàng đầu"><div class="kzhi-cups-inset">' . $html . '</div></nav>';
}

function kzhi_shell_toggle(): string
{
    return '<button class="kzhi-signbtn kzhi-dropdown-swapbtn" type="button" aria-controls="kzhi-margins" aria-expanded="false" aria-label="Mở menu">' . kzhi_icon('menu') . '</button>';
}

function kzhi_shell_find(): string
{
    return '<form class="kzhi-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . kzhi_icon('search')
        . '<label class="screen-reader-text" for="kzhi-q">Tìm kiếm</label>'
        . '<input id="kzhi-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="kzhi-propose" aria-expanded="false" data-suggest>'
        . '<div class="kzhi-propose" id="kzhi-propose" role="region" aria-live="polite" hidden></div></form>';
}

function kzhi_shell_tools(): string
{
    $html = '<button class="kzhi-signbtn kzhi-apex-style" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kzhi_icon('moon') . kzhi_icon('sun') . '</button>';
    return '<div class="kzhi-apex-toolkit">' . $html . kzhi_member_button() . '</div>';
}

function kzhi_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' kzhi-as-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (kzhi_menu('main') as $item) {
        $main .= $link($item, 'kzhi-margins-ref') . kzhi_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (kzhi_menu_view($item['url']) === 'stream' ? '<i class="kzhi-blip" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'kzhi-margins-ref kzhi-margins-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (kzhi_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (kzhi_featured() as $id => $l) {
        $cups .= '<a class="kzhi-margins-cup' . ($here === $id ? ' kzhi-as-current' : '') . '" href="' . esc_url(kzhi_league_url($l)) . '"><span class="kzhi-margins-shield">' . kzhi_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = kzhi_menu_links('top');
    return '<aside class="kzhi-margins" id="kzhi-margins" aria-label="Điều hướng"><div class="kzhi-margins-lintel">' . kzhi_logo('kzhi-margins-symbol')
        . '<button class="kzhi-signbtn kzhi-margins-shut" type="button" data-drawer-close aria-label="Đóng menu">' . kzhi_icon('close') . '</button></div>'
        . '<div class="kzhi-margins-glide"><nav class="kzhi-margins-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="kzhi-margins-chapter" aria-labelledby="kzhi-rail-cups"><h2 class="kzhi-margins-legend" id="kzhi-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="kzhi-margins-chapter kzhi-margins-details" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="kzhi-margins-floor"><button class="kzhi-tonebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kzhi_icon('moon') . kzhi_icon('sun')
        . '<span class="kzhi-tonebtn-dark">Giao diện tối</span><span class="kzhi-tonebtn-light">Giao diện sáng</span></button><span class="kzhi-margins-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="kzhi-shadebox" data-drawer-close aria-hidden="true"></div>';
}

function kzhi_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (kzhi_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? kzhi_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="kzhi-floor-pillar" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function kzhi_shell_social(): string
{
    $html = '';
    foreach (kzhi_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="kzhi-floor-networks">' . $html . '</p>' : '';
}

function kzhi_shell_foot_bottom(): string
{
    return '<div class="kzhi-floor-bottom"><p class="kzhi-floor-wording">© ' . esc_html(kzhi_today('Y') . ' ' . kzhi_brand() . '. ' . kzhi_design('footer_note')) . '</p>'
        . '<nav class="kzhi-floor-lawbox" aria-label="Chính sách">' . kzhi_menu_links('legal') . '</nav>'
        . '<a class="kzhi-floor-climb" href="#main" aria-label="Lên đầu trang">' . kzhi_icon('up') . '</a></div>';
}

function kzhi_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = kzhi_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(kzhi_url($key)) . '" class="' . trim(($key === 'stream' ? 'kzhi-as-live' : '') . ($on ? ' kzhi-as-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . kzhi_icon(KZHI_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="kzhi-dockbar" aria-label="Lối tắt">' . $html . '<button type="button" class="kzhi-dropdown-swapbtn" aria-controls="kzhi-margins" aria-expanded="false">' . kzhi_icon('menu') . '<span>Menu</span></button></nav>';
}
