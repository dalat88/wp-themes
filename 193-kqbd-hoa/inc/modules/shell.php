<?php
defined('ABSPATH') || exit;

function kzho_shell_bar(): string
{
    return '<div class="kzho-ledge"><div class="kzho-ledge-inward"><span class="kzho-ledge-thisday">' . esc_html(kzho_date_label(kzho_today())) . ' · GMT+7</span><nav class="kzho-ledge-pointers" aria-label="Liên kết nhanh">' . kzho_menu_links('top') . '</nav></div></div>';
}

function kzho_shell_leagues(): string
{
    $here = (int) (kzho_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (kzho_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(kzho_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . kzho_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="kzho-cups" aria-label="Giải đấu hàng đầu"><div class="kzho-cups-inward">' . $html . '</div></nav>';
}

function kzho_shell_toggle(): string
{
    return '<button class="kzho-signbtn kzho-menulist-togglebox" type="button" aria-controls="kzho-aisle" aria-expanded="false" aria-label="Mở menu">' . kzho_icon('menu') . '</button>';
}

function kzho_shell_find(): string
{
    return '<form class="kzho-search" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . kzho_icon('search')
        . '<label class="screen-reader-text" for="kzho-q">Tìm kiếm</label>'
        . '<input id="kzho-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="kzho-recommend" aria-expanded="false" data-suggest>'
        . '<div class="kzho-recommend" id="kzho-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function kzho_shell_tools(): string
{
    $html = '<button class="kzho-signbtn kzho-apex-style" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kzho_icon('moon') . kzho_icon('sun') . '</button>';
    return '<div class="kzho-apex-toolbar">' . $html . kzho_member_button() . '</div>';
}

function kzho_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' kzho-by-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (kzho_menu('main') as $item) {
        $main .= $link($item, 'kzho-aisle-path') . kzho_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (kzho_menu_view($item['url']) === 'stream' ? '<i class="kzho-pin" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'kzho-aisle-path kzho-aisle-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (kzho_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (kzho_featured() as $id => $l) {
        $cups .= '<a class="kzho-aisle-cup' . ($here === $id ? ' kzho-by-current' : '') . '" href="' . esc_url(kzho_league_url($l)) . '"><span class="kzho-aisle-insignia">' . kzho_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = kzho_menu_links('top');
    return '<aside class="kzho-aisle" id="kzho-aisle" aria-label="Điều hướng"><div class="kzho-aisle-upperbar">' . kzho_logo('kzho-aisle-logotype')
        . '<button class="kzho-signbtn kzho-aisle-dismiss" type="button" data-drawer-close aria-label="Đóng menu">' . kzho_icon('close') . '</button></div>'
        . '<div class="kzho-aisle-glide"><nav class="kzho-aisle-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="kzho-aisle-sector" aria-labelledby="kzho-rail-cups"><h2 class="kzho-aisle-legend" id="kzho-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="kzho-aisle-sector kzho-aisle-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="kzho-aisle-plinth"><button class="kzho-daynight" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kzho_icon('moon') . kzho_icon('sun')
        . '<span class="kzho-daynight-dark">Giao diện tối</span><span class="kzho-daynight-light">Giao diện sáng</span></button><span class="kzho-aisle-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="kzho-screenlayer" data-drawer-close aria-hidden="true"></div>';
}

function kzho_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (kzho_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? kzho_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="kzho-plinth-colbox" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function kzho_shell_social(): string
{
    $html = '';
    foreach (kzho_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="kzho-plinth-sharebar">' . $html . '</p>' : '';
}

function kzho_shell_foot_bottom(): string
{
    return '<div class="kzho-plinth-bottom"><p class="kzho-plinth-content">© ' . esc_html(kzho_today('Y') . ' ' . kzho_brand() . '. ' . kzho_design('footer_note')) . '</p>'
        . '<nav class="kzho-plinth-notices" aria-label="Chính sách">' . kzho_menu_links('legal') . '</nav>'
        . '<a class="kzho-plinth-higher" href="#main" aria-label="Lên đầu trang">' . kzho_icon('up') . '</a></div>';
}

function kzho_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = kzho_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(kzho_url($key)) . '" class="' . trim(($key === 'stream' ? 'kzho-by-live' : '') . ($on ? ' kzho-by-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . kzho_icon(KZHO_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="kzho-mobilebar" aria-label="Lối tắt">' . $html . '<button type="button" class="kzho-menulist-togglebox" aria-controls="kzho-aisle" aria-expanded="false">' . kzho_icon('menu') . '<span>Menu</span></button></nav>';
}
