<?php
defined('ABSPATH') || exit;

function bdbh_shell_bar(): string
{
    return '<div class="bdbh-rod"><div class="bdbh-rod-inward"><span class="bdbh-rod-dayitem">' . esc_html(bdbh_date_label(bdbh_today())) . ' · GMT+7</span><nav class="bdbh-rod-refs" aria-label="Liên kết nhanh">' . bdbh_menu_links('top') . '</nav></div></div>';
}

function bdbh_shell_leagues(): string
{
    $here = (int) (bdbh_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (bdbh_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(bdbh_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . bdbh_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="bdbh-cups" aria-label="Giải đấu hàng đầu"><div class="bdbh-cups-inward">' . $html . '</div></nav>';
}

function bdbh_shell_toggle(): string
{
    return '<button class="bdbh-tinybtn bdbh-choices-turnbtn" type="button" aria-controls="bdbh-sidestrip" aria-expanded="false" aria-label="Mở menu">' . bdbh_icon('menu') . '</button>';
}

function bdbh_shell_find(): string
{
    return '<form class="bdbh-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . bdbh_icon('search')
        . '<label class="screen-reader-text" for="bdbh-q">Tìm kiếm</label>'
        . '<input id="bdbh-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="bdbh-recommend" aria-expanded="false" data-suggest>'
        . '<div class="bdbh-recommend" id="bdbh-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function bdbh_shell_tools(): string
{
    $html = '<button class="bdbh-tinybtn bdbh-upper-modality" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bdbh_icon('moon') . bdbh_icon('sun') . '</button>';
    return '<div class="bdbh-upper-helpers">' . $html . bdbh_member_button() . '</div>';
}

function bdbh_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' bdbh-can-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (bdbh_menu('main') as $item) {
        $main .= $link($item, 'bdbh-sidestrip-ref') . bdbh_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (bdbh_menu_view($item['url']) === 'stream' ? '<i class="bdbh-blip" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'bdbh-sidestrip-ref bdbh-sidestrip-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (bdbh_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (bdbh_featured() as $id => $l) {
        $cups .= '<a class="bdbh-sidestrip-cup' . ($here === $id ? ' bdbh-can-current' : '') . '" href="' . esc_url(bdbh_league_url($l)) . '"><span class="bdbh-sidestrip-coat">' . bdbh_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = bdbh_menu_links('top');
    return '<aside class="bdbh-sidestrip" id="bdbh-sidestrip" aria-label="Điều hướng"><div class="bdbh-sidestrip-crown">' . bdbh_logo('bdbh-sidestrip-logotype')
        . '<button class="bdbh-tinybtn bdbh-sidestrip-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . bdbh_icon('close') . '</button></div>'
        . '<div class="bdbh-sidestrip-roll"><nav class="bdbh-sidestrip-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="bdbh-sidestrip-sector" aria-labelledby="bdbh-rail-cups"><h2 class="bdbh-sidestrip-tagtext" id="bdbh-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="bdbh-sidestrip-sector bdbh-sidestrip-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="bdbh-sidestrip-ground"><button class="bdbh-daynight" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bdbh_icon('moon') . bdbh_icon('sun')
        . '<span class="bdbh-daynight-dark">Giao diện tối</span><span class="bdbh-daynight-light">Giao diện sáng</span></button><span class="bdbh-sidestrip-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="bdbh-underlay" data-drawer-close aria-hidden="true"></div>';
}

function bdbh_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (bdbh_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? bdbh_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="bdbh-ground-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function bdbh_shell_social(): string
{
    $html = '';
    foreach (bdbh_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="bdbh-ground-community">' . $html . '</p>' : '';
}

function bdbh_shell_foot_bottom(): string
{
    return '<div class="bdbh-ground-bottom"><p class="bdbh-ground-prose">© ' . esc_html(bdbh_today('Y') . ' ' . bdbh_brand() . '. ' . bdbh_design('footer_note')) . '</p>'
        . '<nav class="bdbh-ground-rules" aria-label="Chính sách">' . bdbh_menu_links('legal') . '</nav>'
        . '<a class="bdbh-ground-rise" href="#main" aria-label="Lên đầu trang">' . bdbh_icon('up') . '</a></div>';
}

function bdbh_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = bdbh_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(bdbh_url($key)) . '" class="' . trim(($key === 'stream' ? 'bdbh-can-live' : '') . ($on ? ' bdbh-can-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . bdbh_icon(BDBH_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="bdbh-bottombar" aria-label="Lối tắt">' . $html . '<button type="button" class="bdbh-choices-turnbtn" aria-controls="bdbh-sidestrip" aria-expanded="false">' . bdbh_icon('menu') . '<span>Menu</span></button></nav>';
}
