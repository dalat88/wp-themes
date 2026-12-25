<?php
defined('ABSPATH') || exit;

function tlk_shell_toggle(): string
{
    return '<button class="tlk-glyphbtn tlk-dropdown-flipbtn" type="button" aria-controls="tlk-sidestrip" aria-expanded="false" aria-label="Mở menu">' . tlk_icon('menu') . '</button>';
}

function tlk_shell_find(): string
{
    return '<form class="tlk-lookup" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . tlk_icon('search')
        . '<label class="screen-reader-text" for="tlk-q">Tìm kiếm</label>'
        . '<input id="tlk-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="tlk-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="tlk-relatedbox" id="tlk-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function tlk_shell_tools(): string
{
    $html = '<button class="tlk-glyphbtn tlk-summit-setup" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . tlk_icon('moon') . tlk_icon('sun') . '</button>';
    return '<div class="tlk-summit-gear">' . $html . tlk_member_button() . '</div>';
}

function tlk_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' tlk-be-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (tlk_menu('main') as $item) {
        $main .= $link($item, 'tlk-sidestrip-ref') . tlk_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (tlk_menu_view($item['url']) === 'stream' ? '<i class="tlk-speck" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'tlk-sidestrip-ref tlk-sidestrip-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (tlk_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (tlk_featured() as $id => $l) {
        $cups .= '<a class="tlk-sidestrip-cup' . ($here === $id ? ' tlk-be-current' : '') . '" href="' . esc_url(tlk_league_url($l)) . '"><span class="tlk-sidestrip-shield">' . tlk_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = tlk_menu_links('top');
    return '<aside class="tlk-sidestrip" id="tlk-sidestrip" aria-label="Điều hướng"><div class="tlk-sidestrip-masthead">' . tlk_logo('tlk-sidestrip-crestmark')
        . '<button class="tlk-glyphbtn tlk-sidestrip-dismiss" type="button" data-drawer-close aria-label="Đóng menu">' . tlk_icon('close') . '</button></div>'
        . '<div class="tlk-sidestrip-swipe"><nav class="tlk-sidestrip-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="tlk-sidestrip-area" aria-labelledby="tlk-rail-cups"><h2 class="tlk-sidestrip-caption" id="tlk-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="tlk-sidestrip-area tlk-sidestrip-data" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="tlk-sidestrip-bottomline"><button class="tlk-lightbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . tlk_icon('moon') . tlk_icon('sun')
        . '<span class="tlk-lightbtn-dark">Giao diện tối</span><span class="tlk-lightbtn-light">Giao diện sáng</span></button><span class="tlk-sidestrip-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="tlk-dimlayer" data-drawer-close aria-hidden="true"></div>';
}

function tlk_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (tlk_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? tlk_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="tlk-bottomline-colbox" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function tlk_shell_social(): string
{
    $html = '';
    foreach (tlk_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="tlk-bottomline-networks">' . $html . '</p>' : '';
}

function tlk_shell_foot_bottom(): string
{
    return '<div class="tlk-bottomline-bottom"><p class="tlk-bottomline-wording">© ' . esc_html(tlk_today('Y') . ' ' . tlk_brand() . '. ' . tlk_design('footer_note')) . '</p>'
        . '<nav class="tlk-bottomline-rules" aria-label="Chính sách">' . tlk_menu_links('legal') . '</nav>'
        . '<a class="tlk-bottomline-gain" href="#main" aria-label="Lên đầu trang">' . tlk_icon('up') . '</a></div>';
}

function tlk_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = tlk_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(tlk_url($key)) . '" class="' . trim(($key === 'stream' ? 'tlk-be-live' : '') . ($on ? ' tlk-be-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . tlk_icon(TLK_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="tlk-thumbbar" aria-label="Lối tắt">' . $html . '<button type="button" class="tlk-dropdown-flipbtn" aria-controls="tlk-sidestrip" aria-expanded="false">' . tlk_icon('menu') . '<span>Menu</span></button></nav>';
}
