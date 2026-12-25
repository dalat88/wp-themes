<?php
defined('ABSPATH') || exit;

function bdlv_shell_bar(): string
{
    return '<div class="bdlv-rod"><div class="bdlv-rod-inner"><span class="bdlv-rod-dayone">' . esc_html(bdlv_date_label(bdlv_today())) . ' · GMT+7</span><nav class="bdlv-rod-refs" aria-label="Liên kết nhanh">' . bdlv_menu_links('top') . '</nav></div></div>';
}

function bdlv_shell_leagues(): string
{
    $here = (int) (bdlv_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (bdlv_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(bdlv_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . bdlv_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="bdlv-cups" aria-label="Giải đấu hàng đầu"><div class="bdlv-cups-inner">' . $html . '</div></nav>';
}

function bdlv_shell_toggle(): string
{
    return '<button class="bdlv-glyphbtn bdlv-menulist-flipbtn" type="button" aria-controls="bdlv-sidecol" aria-expanded="false" aria-label="Mở menu">' . bdlv_icon('menu') . '</button>';
}

function bdlv_shell_find(): string
{
    return '<form class="bdlv-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . bdlv_icon('search')
        . '<label class="screen-reader-text" for="bdlv-q">Tìm kiếm</label>'
        . '<input id="bdlv-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="bdlv-propose" aria-expanded="false" data-suggest>'
        . '<div class="bdlv-propose" id="bdlv-propose" role="region" aria-live="polite" hidden></div></form>';
}

function bdlv_shell_tools(): string
{
    $html = '<button class="bdlv-glyphbtn bdlv-high-style" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bdlv_icon('moon') . bdlv_icon('sun') . '</button>';
    return '<div class="bdlv-high-kit">' . $html . bdlv_member_button() . '</div>';
}

function bdlv_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' bdlv-may-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (bdlv_menu('main') as $item) {
        $main .= $link($item, 'bdlv-sidecol-anchor') . bdlv_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (bdlv_menu_view($item['url']) === 'stream' ? '<i class="bdlv-pin" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'bdlv-sidecol-anchor bdlv-sidecol-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (bdlv_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (bdlv_featured() as $id => $l) {
        $cups .= '<a class="bdlv-sidecol-cup' . ($here === $id ? ' bdlv-may-current' : '') . '" href="' . esc_url(bdlv_league_url($l)) . '"><span class="bdlv-sidecol-insignia">' . bdlv_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = bdlv_menu_links('top');
    return '<aside class="bdlv-sidecol" id="bdlv-sidecol" aria-label="Điều hướng"><div class="bdlv-sidecol-header">' . bdlv_logo('bdlv-sidecol-trademark')
        . '<button class="bdlv-glyphbtn bdlv-sidecol-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . bdlv_icon('close') . '</button></div>'
        . '<div class="bdlv-sidecol-roll"><nav class="bdlv-sidecol-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="bdlv-sidecol-chapter" aria-labelledby="bdlv-rail-cups"><h2 class="bdlv-sidecol-caption" id="bdlv-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="bdlv-sidecol-chapter bdlv-sidecol-summary" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="bdlv-sidecol-closing"><button class="bdlv-themebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bdlv_icon('moon') . bdlv_icon('sun')
        . '<span class="bdlv-themebtn-dark">Giao diện tối</span><span class="bdlv-themebtn-light">Giao diện sáng</span></button><span class="bdlv-sidecol-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="bdlv-dimlayer" data-drawer-close aria-hidden="true"></div>';
}

function bdlv_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (bdlv_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? bdlv_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="bdlv-closing-lane" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function bdlv_shell_social(): string
{
    $html = '';
    foreach (bdlv_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="bdlv-closing-share">' . $html . '</p>' : '';
}

function bdlv_shell_foot_bottom(): string
{
    return '<div class="bdlv-closing-bottom"><p class="bdlv-closing-passage">© ' . esc_html(bdlv_today('Y') . ' ' . bdlv_brand() . '. ' . bdlv_design('footer_note')) . '</p>'
        . '<nav class="bdlv-closing-notices" aria-label="Chính sách">' . bdlv_menu_links('legal') . '</nav>'
        . '<a class="bdlv-closing-rise" href="#main" aria-label="Lên đầu trang">' . bdlv_icon('up') . '</a></div>';
}

function bdlv_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = bdlv_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(bdlv_url($key)) . '" class="' . trim(($key === 'stream' ? 'bdlv-may-live' : '') . ($on ? ' bdlv-may-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . bdlv_icon(BDLV_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="bdlv-thumbbar" aria-label="Lối tắt">' . $html . '<button type="button" class="bdlv-menulist-flipbtn" aria-controls="bdlv-sidecol" aria-expanded="false">' . bdlv_icon('menu') . '<span>Menu</span></button></nav>';
}
