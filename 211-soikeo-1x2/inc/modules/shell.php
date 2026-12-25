<?php
defined('ABSPATH') || exit;

function skmw_shell_toggle(): string
{
    return '<button class="skmw-tinybtn skmw-navlist-flipbtn" type="button" aria-controls="skmw-sidecol" aria-expanded="false" aria-label="Mở menu">' . skmw_icon('menu') . '</button>';
}

function skmw_shell_find(): string
{
    return '<form class="skmw-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . skmw_icon('search')
        . '<label class="screen-reader-text" for="skmw-q">Tìm kiếm</label>'
        . '<input id="skmw-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="skmw-propose" aria-expanded="false" data-suggest>'
        . '<div class="skmw-propose" id="skmw-propose" role="region" aria-live="polite" hidden></div></form>';
}

function skmw_shell_tools(): string
{
    $html = '<button class="skmw-tinybtn skmw-summit-method" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . skmw_icon('moon') . skmw_icon('sun') . '</button>';
    return '<div class="skmw-summit-toolbar">' . $html . skmw_member_button() . '</div>';
}

function skmw_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' skmw-sta-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (skmw_menu('main') as $item) {
        $main .= $link($item, 'skmw-sidecol-hyperlink') . skmw_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (skmw_menu_view($item['url']) === 'stream' ? '<i class="skmw-speck" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'skmw-sidecol-hyperlink skmw-sidecol-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (skmw_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (skmw_featured() as $id => $l) {
        $cups .= '<a class="skmw-sidecol-cup' . ($here === $id ? ' skmw-sta-current' : '') . '" href="' . esc_url(skmw_league_url($l)) . '"><span class="skmw-sidecol-clubmark">' . skmw_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = skmw_menu_links('top');
    return '<aside class="skmw-sidecol" id="skmw-sidecol" aria-label="Điều hướng"><div class="skmw-sidecol-toprow">' . skmw_logo('skmw-sidecol-symbol')
        . '<button class="skmw-tinybtn skmw-sidecol-exit" type="button" data-drawer-close aria-label="Đóng menu">' . skmw_icon('close') . '</button></div>'
        . '<div class="skmw-sidecol-swipe"><nav class="skmw-sidecol-pilot" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="skmw-sidecol-area" aria-labelledby="skmw-rail-cups"><h2 class="skmw-sidecol-tagtext" id="skmw-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="skmw-sidecol-area skmw-sidecol-details" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="skmw-sidecol-basement"><button class="skmw-lampbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . skmw_icon('moon') . skmw_icon('sun')
        . '<span class="skmw-lampbtn-dark">Giao diện tối</span><span class="skmw-lampbtn-light">Giao diện sáng</span></button><span class="skmw-sidecol-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="skmw-screenlayer" data-drawer-close aria-hidden="true"></div>';
}

function skmw_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (skmw_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? skmw_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="skmw-basement-colbox" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function skmw_shell_social(): string
{
    $html = '';
    foreach (skmw_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="skmw-basement-networks">' . $html . '</p>' : '';
}

function skmw_shell_foot_bottom(): string
{
    return '<div class="skmw-basement-bottom"><p class="skmw-basement-content">© ' . esc_html(skmw_today('Y') . ' ' . skmw_brand() . '. ' . skmw_design('footer_note')) . '</p>'
        . '<nav class="skmw-basement-lawful" aria-label="Chính sách">' . skmw_menu_links('legal') . '</nav>'
        . '<a class="skmw-basement-grow" href="#main" aria-label="Lên đầu trang">' . skmw_icon('up') . '</a></div>';
}

function skmw_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = skmw_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(skmw_url($key)) . '" class="' . trim(($key === 'stream' ? 'skmw-sta-live' : '') . ($on ? ' skmw-sta-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . skmw_icon(SKMW_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="skmw-bottombar" aria-label="Lối tắt">' . $html . '<button type="button" class="skmw-navlist-flipbtn" aria-controls="skmw-sidecol" aria-expanded="false">' . skmw_icon('menu') . '<span>Menu</span></button></nav>';
}
