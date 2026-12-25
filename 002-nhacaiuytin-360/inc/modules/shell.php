<?php
defined('ABSPATH') || exit;

function utts_shell_toggle(): string
{
    return '<button class="utts-tinybtn utts-dropdown-onoff" type="button" aria-controls="utts-aisle" aria-expanded="false" aria-label="Mở menu">' . utts_icon('menu') . '</button>';
}

function utts_shell_find(): string
{
    return '<form class="utts-searchbox" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . utts_icon('search')
        . '<label class="screen-reader-text" for="utts-q">Tìm kiếm</label>'
        . '<input id="utts-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="utts-related" aria-expanded="false" data-suggest>'
        . '<div class="utts-related" id="utts-related" role="region" aria-live="polite" hidden></div></form>';
}

function utts_shell_tools(): string
{
    $html = '<button class="utts-tinybtn utts-high-manner" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . utts_icon('moon') . utts_icon('sun') . '</button>';
    return '<div class="utts-high-kit">' . $html . utts_member_button() . '</div>';
}

function utts_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' utts-at-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (utts_menu('main') as $item) {
        $main .= $link($item, 'utts-aisle-path') . utts_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (utts_menu_view($item['url']) === 'stream' ? '<i class="utts-bullet" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'utts-aisle-path utts-aisle-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (utts_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (utts_featured() as $id => $l) {
        $cups .= '<a class="utts-aisle-cup' . ($here === $id ? ' utts-at-current' : '') . '" href="' . esc_url(utts_league_url($l)) . '"><span class="utts-aisle-badge">' . utts_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = utts_menu_links('top');
    return '<aside class="utts-aisle" id="utts-aisle" aria-label="Điều hướng"><div class="utts-aisle-lintel">' . utts_logo('utts-aisle-trademark')
        . '<button class="utts-tinybtn utts-aisle-dismiss" type="button" data-drawer-close aria-label="Đóng menu">' . utts_icon('close') . '</button></div>'
        . '<div class="utts-aisle-overflow"><nav class="utts-aisle-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="utts-aisle-partbox" aria-labelledby="utts-rail-cups"><h2 class="utts-aisle-lettering" id="utts-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="utts-aisle-partbox utts-aisle-infobox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="utts-aisle-plinth"><button class="utts-tonebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . utts_icon('moon') . utts_icon('sun')
        . '<span class="utts-tonebtn-dark">Giao diện tối</span><span class="utts-tonebtn-light">Giao diện sáng</span></button><span class="utts-aisle-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="utts-mask" data-drawer-close aria-hidden="true"></div>';
}

function utts_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (utts_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? utts_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="utts-plinth-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function utts_shell_social(): string
{
    $html = '';
    foreach (utts_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="utts-plinth-networks">' . $html . '</p>' : '';
}

function utts_shell_foot_bottom(): string
{
    return '<div class="utts-plinth-bottom"><p class="utts-plinth-prose">© ' . esc_html(utts_today('Y') . ' ' . utts_brand() . '. ' . utts_design('footer_note')) . '</p>'
        . '<nav class="utts-plinth-terms" aria-label="Chính sách">' . utts_menu_links('legal') . '</nav>'
        . '<a class="utts-plinth-higher" href="#main" aria-label="Lên đầu trang">' . utts_icon('up') . '</a></div>';
}

function utts_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = utts_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(utts_url($key)) . '" class="' . trim(($key === 'stream' ? 'utts-at-live' : '') . ($on ? ' utts-at-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . utts_icon(UTTS_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="utts-bottombar" aria-label="Lối tắt">' . $html . '<button type="button" class="utts-dropdown-onoff" aria-controls="utts-aisle" aria-expanded="false">' . utts_icon('menu') . '<span>Menu</span></button></nav>';
}
