<?php
defined('ABSPATH') || exit;

function bdl_shell_toggle(): string
{
    return '<button class="bdl-signbtn bdl-navlist-switchbtn" type="button" aria-controls="bdl-sidestrip" aria-expanded="false" aria-label="Mở menu">' . bdl_icon('menu') . '</button>';
}

function bdl_shell_find(): string
{
    return '<form class="bdl-searchbox" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . bdl_icon('search')
        . '<label class="screen-reader-text" for="bdl-q">Tìm kiếm</label>'
        . '<input id="bdl-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="bdl-related" aria-expanded="false" data-suggest>'
        . '<div class="bdl-related" id="bdl-related" role="region" aria-live="polite" hidden></div></form>';
}

function bdl_shell_tools(): string
{
    $html = '<button class="bdl-signbtn bdl-summit-kind" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bdl_icon('moon') . bdl_icon('sun') . '</button>';
    return '<div class="bdl-summit-utilities">' . $html . bdl_member_button() . '</div>';
}

function bdl_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' bdl-has-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (bdl_menu('main') as $item) {
        $main .= $link($item, 'bdl-sidestrip-hyperlink') . bdl_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (bdl_menu_view($item['url']) === 'stream' ? '<i class="bdl-point" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'bdl-sidestrip-hyperlink bdl-sidestrip-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (bdl_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (bdl_featured() as $id => $l) {
        $cups .= '<a class="bdl-sidestrip-cup' . ($here === $id ? ' bdl-has-current' : '') . '" href="' . esc_url(bdl_league_url($l)) . '"><span class="bdl-sidestrip-shield">' . bdl_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = bdl_menu_links('top');
    return '<aside class="bdl-sidestrip" id="bdl-sidestrip" aria-label="Điều hướng"><div class="bdl-sidestrip-heading">' . bdl_logo('bdl-sidestrip-emblem')
        . '<button class="bdl-signbtn bdl-sidestrip-shut" type="button" data-drawer-close aria-label="Đóng menu">' . bdl_icon('close') . '</button></div>'
        . '<div class="bdl-sidestrip-slider"><nav class="bdl-sidestrip-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="bdl-sidestrip-partbox" aria-labelledby="bdl-rail-cups"><h2 class="bdl-sidestrip-lettering" id="bdl-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="bdl-sidestrip-partbox bdl-sidestrip-data" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="bdl-sidestrip-basement"><button class="bdl-daynight" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bdl_icon('moon') . bdl_icon('sun')
        . '<span class="bdl-daynight-dark">Giao diện tối</span><span class="bdl-daynight-light">Giao diện sáng</span></button><span class="bdl-sidestrip-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="bdl-dimlayer" data-drawer-close aria-hidden="true"></div>';
}

function bdl_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (bdl_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? bdl_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="bdl-basement-colbox" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function bdl_shell_social(): string
{
    $html = '';
    foreach (bdl_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="bdl-basement-sharebar">' . $html . '</p>' : '';
}

function bdl_shell_foot_bottom(): string
{
    return '<div class="bdl-basement-bottom"><p class="bdl-basement-wording">© ' . esc_html(bdl_today('Y') . ' ' . bdl_brand() . '. ' . bdl_design('footer_note')) . '</p>'
        . '<nav class="bdl-basement-rules" aria-label="Chính sách">' . bdl_menu_links('legal') . '</nav>'
        . '<a class="bdl-basement-gain" href="#main" aria-label="Lên đầu trang">' . bdl_icon('up') . '</a></div>';
}

function bdl_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = bdl_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(bdl_url($key)) . '" class="' . trim(($key === 'stream' ? 'bdl-has-live' : '') . ($on ? ' bdl-has-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . bdl_icon(BDL_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="bdl-mobilebar" aria-label="Lối tắt">' . $html . '<button type="button" class="bdl-navlist-switchbtn" aria-controls="bdl-sidestrip" aria-expanded="false">' . bdl_icon('menu') . '<span>Menu</span></button></nav>';
}
