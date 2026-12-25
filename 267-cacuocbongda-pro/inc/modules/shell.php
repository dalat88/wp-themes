<?php
defined('ABSPATH') || exit;

function ccp_shell_toggle(): string
{
    return '<button class="ccp-iconbtn ccp-menubox-onoff" type="button" aria-controls="ccp-balcony" aria-expanded="false" aria-label="Mở menu">' . ccp_icon('menu') . '</button>';
}

function ccp_shell_find(): string
{
    return '<form class="ccp-lookup" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . ccp_icon('search')
        . '<label class="screen-reader-text" for="ccp-q">Tìm kiếm</label>'
        . '<input id="ccp-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="ccp-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="ccp-relatedbox" id="ccp-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function ccp_shell_tools(): string
{
    $html = '<button class="ccp-iconbtn ccp-summit-setup" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . ccp_icon('moon') . ccp_icon('sun') . '</button>';
    return '<div class="ccp-summit-helpers">' . $html . ccp_member_button() . '</div>';
}

function ccp_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' ccp-sta-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (ccp_menu('main') as $item) {
        $main .= $link($item, 'ccp-balcony-ref') . ccp_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (ccp_menu_view($item['url']) === 'stream' ? '<i class="ccp-point" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'ccp-balcony-ref ccp-balcony-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (ccp_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (ccp_featured() as $id => $l) {
        $cups .= '<a class="ccp-balcony-cup' . ($here === $id ? ' ccp-sta-current' : '') . '" href="' . esc_url(ccp_league_url($l)) . '"><span class="ccp-balcony-coat">' . ccp_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = ccp_menu_links('top');
    return '<aside class="ccp-balcony" id="ccp-balcony" aria-label="Điều hướng"><div class="ccp-balcony-lintel">' . ccp_logo('ccp-balcony-logotype')
        . '<button class="ccp-iconbtn ccp-balcony-dismiss" type="button" data-drawer-close aria-label="Đóng menu">' . ccp_icon('close') . '</button></div>'
        . '<div class="ccp-balcony-roll"><nav class="ccp-balcony-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="ccp-balcony-partbox" aria-labelledby="ccp-rail-cups"><h2 class="ccp-balcony-titlebit" id="ccp-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="ccp-balcony-partbox ccp-balcony-facts" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="ccp-balcony-closing"><button class="ccp-daynight" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . ccp_icon('moon') . ccp_icon('sun')
        . '<span class="ccp-daynight-dark">Giao diện tối</span><span class="ccp-daynight-light">Giao diện sáng</span></button><span class="ccp-balcony-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="ccp-dimlayer" data-drawer-close aria-hidden="true"></div>';
}

function ccp_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (ccp_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? ccp_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="ccp-closing-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function ccp_shell_social(): string
{
    $html = '';
    foreach (ccp_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="ccp-closing-sociallinks">' . $html . '</p>' : '';
}

function ccp_shell_foot_bottom(): string
{
    return '<div class="ccp-closing-bottom"><p class="ccp-closing-wording">© ' . esc_html(ccp_today('Y') . ' ' . ccp_brand() . '. ' . ccp_design('footer_note')) . '</p>'
        . '<nav class="ccp-closing-terms" aria-label="Chính sách">' . ccp_menu_links('legal') . '</nav>'
        . '<a class="ccp-closing-rise" href="#main" aria-label="Lên đầu trang">' . ccp_icon('up') . '</a></div>';
}

function ccp_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = ccp_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(ccp_url($key)) . '" class="' . trim(($key === 'stream' ? 'ccp-sta-live' : '') . ($on ? ' ccp-sta-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . ccp_icon(CCP_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="ccp-thumbbar" aria-label="Lối tắt">' . $html . '<button type="button" class="ccp-menubox-onoff" aria-controls="ccp-balcony" aria-expanded="false">' . ccp_icon('menu') . '<span>Menu</span></button></nav>';
}
