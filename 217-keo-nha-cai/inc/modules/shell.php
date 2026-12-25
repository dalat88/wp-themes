<?php
defined('ABSPATH') || exit;

function knk_shell_toggle(): string
{
    return '<button class="knk-iconbtn knk-menubox-flipbtn" type="button" aria-controls="knk-margins" aria-expanded="false" aria-label="Mở menu">' . knk_icon('menu') . '</button>';
}

function knk_shell_find(): string
{
    return '<form class="knk-search" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . knk_icon('search')
        . '<label class="screen-reader-text" for="knk-q">Tìm kiếm</label>'
        . '<input id="knk-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="knk-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="knk-relatedbox" id="knk-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function knk_shell_tools(): string
{
    $html = '<button class="knk-iconbtn knk-summit-setup" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knk_icon('moon') . knk_icon('sun') . '</button>';
    return '<div class="knk-summit-utilities">' . $html . knk_member_button() . '</div>';
}

function knk_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' knk-so-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (knk_menu('main') as $item) {
        $main .= $link($item, 'knk-margins-url') . knk_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (knk_menu_view($item['url']) === 'stream' ? '<i class="knk-pin" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'knk-margins-url knk-margins-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (knk_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (knk_featured() as $id => $l) {
        $cups .= '<a class="knk-margins-cup' . ($here === $id ? ' knk-so-current' : '') . '" href="' . esc_url(knk_league_url($l)) . '"><span class="knk-margins-coat">' . knk_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = knk_menu_links('top');
    return '<aside class="knk-margins" id="knk-margins" aria-label="Điều hướng"><div class="knk-margins-lintel">' . knk_logo('knk-margins-crestmark')
        . '<button class="knk-iconbtn knk-margins-dismiss" type="button" data-drawer-close aria-label="Đóng menu">' . knk_icon('close') . '</button></div>'
        . '<div class="knk-margins-roll"><nav class="knk-margins-pilot" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="knk-margins-area" aria-labelledby="knk-rail-cups"><h2 class="knk-margins-caption" id="knk-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="knk-margins-area knk-margins-data" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="knk-margins-basement"><button class="knk-lightbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knk_icon('moon') . knk_icon('sun')
        . '<span class="knk-lightbtn-dark">Giao diện tối</span><span class="knk-lightbtn-light">Giao diện sáng</span></button><span class="knk-margins-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="knk-screenlayer" data-drawer-close aria-hidden="true"></div>';
}

function knk_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (knk_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? knk_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="knk-basement-lane" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function knk_shell_social(): string
{
    $html = '';
    foreach (knk_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="knk-basement-share">' . $html . '</p>' : '';
}

function knk_shell_foot_bottom(): string
{
    return '<div class="knk-basement-bottom"><p class="knk-basement-passage">© ' . esc_html(knk_today('Y') . ' ' . knk_brand() . '. ' . knk_design('footer_note')) . '</p>'
        . '<nav class="knk-basement-lawbox" aria-label="Chính sách">' . knk_menu_links('legal') . '</nav>'
        . '<a class="knk-basement-climb" href="#main" aria-label="Lên đầu trang">' . knk_icon('up') . '</a></div>';
}

function knk_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = knk_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(knk_url($key)) . '" class="' . trim(($key === 'stream' ? 'knk-so-live' : '') . ($on ? ' knk-so-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . knk_icon(KNK_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="knk-dockbar" aria-label="Lối tắt">' . $html . '<button type="button" class="knk-menubox-flipbtn" aria-controls="knk-margins" aria-expanded="false">' . knk_icon('menu') . '<span>Menu</span></button></nav>';
}
