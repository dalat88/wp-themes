<?php
defined('ABSPATH') || exit;

function bds_shell_toggle(): string
{
    return '<button class="bds-signbtn bds-navlist-togglebox" type="button" aria-controls="bds-column" aria-expanded="false" aria-label="Mở menu">' . bds_icon('menu') . '</button>';
}

function bds_shell_find(): string
{
    return '<form class="bds-search" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . bds_icon('search')
        . '<label class="screen-reader-text" for="bds-q">Tìm kiếm</label>'
        . '<input id="bds-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="bds-propose" aria-expanded="false" data-suggest>'
        . '<div class="bds-propose" id="bds-propose" role="region" aria-live="polite" hidden></div></form>';
}

function bds_shell_tools(): string
{
    $html = '<button class="bds-signbtn bds-high-method" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bds_icon('moon') . bds_icon('sun') . '</button>';
    return '<div class="bds-high-toolkit">' . $html . bds_member_button() . '</div>';
}

function bds_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' bds-be-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (bds_menu('main') as $item) {
        $main .= $link($item, 'bds-column-anchor') . bds_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (bds_menu_view($item['url']) === 'stream' ? '<i class="bds-pin" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'bds-column-anchor bds-column-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (bds_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (bds_featured() as $id => $l) {
        $cups .= '<a class="bds-column-cup' . ($here === $id ? ' bds-be-current' : '') . '" href="' . esc_url(bds_league_url($l)) . '"><span class="bds-column-insignia">' . bds_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = bds_menu_links('top');
    return '<aside class="bds-column" id="bds-column" aria-label="Điều hướng"><div class="bds-column-header">' . bds_logo('bds-column-trademark')
        . '<button class="bds-signbtn bds-column-closing" type="button" data-drawer-close aria-label="Đóng menu">' . bds_icon('close') . '</button></div>'
        . '<div class="bds-column-slider"><nav class="bds-column-pilot" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="bds-column-section" aria-labelledby="bds-rail-cups"><h2 class="bds-column-namebox" id="bds-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="bds-column-section bds-column-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="bds-column-base"><button class="bds-lampbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bds_icon('moon') . bds_icon('sun')
        . '<span class="bds-lampbtn-dark">Giao diện tối</span><span class="bds-lampbtn-light">Giao diện sáng</span></button><span class="bds-column-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="bds-shadebox" data-drawer-close aria-hidden="true"></div>';
}

function bds_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (bds_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? bds_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="bds-base-colbox" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function bds_shell_social(): string
{
    $html = '';
    foreach (bds_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="bds-base-sharebar">' . $html . '</p>' : '';
}

function bds_shell_foot_bottom(): string
{
    return '<div class="bds-base-bottom"><p class="bds-base-wording">© ' . esc_html(bds_today('Y') . ' ' . bds_brand() . '. ' . bds_design('footer_note')) . '</p>'
        . '<nav class="bds-base-notices" aria-label="Chính sách">' . bds_menu_links('legal') . '</nav>'
        . '<a class="bds-base-grow" href="#main" aria-label="Lên đầu trang">' . bds_icon('up') . '</a></div>';
}

function bds_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = bds_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(bds_url($key)) . '" class="' . trim(($key === 'stream' ? 'bds-be-live' : '') . ($on ? ' bds-be-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . bds_icon(BDS_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="bds-bottomnav" aria-label="Lối tắt">' . $html . '<button type="button" class="bds-navlist-togglebox" aria-controls="bds-column" aria-expanded="false">' . bds_icon('menu') . '<span>Menu</span></button></nav>';
}
