<?php
defined('ABSPATH') || exit;

function gohu_shell_toggle(): string
{
    return '<button class="gohu-glyphbtn gohu-navlist-turnbtn" type="button" aria-controls="gohu-siding" aria-expanded="false" aria-label="Mở menu">' . gohu_icon('menu') . '</button>';
}

function gohu_shell_find(): string
{
    return '<form class="gohu-searchbox" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . gohu_icon('search')
        . '<label class="screen-reader-text" for="gohu-q">Tìm kiếm</label>'
        . '<input id="gohu-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="gohu-recommend" aria-expanded="false" data-suggest>'
        . '<div class="gohu-recommend" id="gohu-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function gohu_shell_tools(): string
{
    $html = '<button class="gohu-glyphbtn gohu-summit-kind" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . gohu_icon('moon') . gohu_icon('sun') . '</button>';
    return '<div class="gohu-summit-helpers">' . $html . gohu_member_button() . '</div>';
}

function gohu_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' gohu-has-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (gohu_menu('main') as $item) {
        $main .= $link($item, 'gohu-siding-hyperlink') . gohu_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (gohu_menu_view($item['url']) === 'stream' ? '<i class="gohu-spot" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'gohu-siding-hyperlink gohu-siding-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (gohu_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (gohu_featured() as $id => $l) {
        $cups .= '<a class="gohu-siding-cup' . ($here === $id ? ' gohu-has-current' : '') . '" href="' . esc_url(gohu_league_url($l)) . '"><span class="gohu-siding-badge">' . gohu_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = gohu_menu_links('top');
    return '<aside class="gohu-siding" id="gohu-siding" aria-label="Điều hướng"><div class="gohu-siding-header">' . gohu_logo('gohu-siding-trademark')
        . '<button class="gohu-glyphbtn gohu-siding-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . gohu_icon('close') . '</button></div>'
        . '<div class="gohu-siding-roll"><nav class="gohu-siding-pilot" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="gohu-siding-partbox" aria-labelledby="gohu-rail-cups"><h2 class="gohu-siding-tagtext" id="gohu-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="gohu-siding-partbox gohu-siding-data" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="gohu-siding-base"><button class="gohu-themebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . gohu_icon('moon') . gohu_icon('sun')
        . '<span class="gohu-themebtn-dark">Giao diện tối</span><span class="gohu-themebtn-light">Giao diện sáng</span></button><span class="gohu-siding-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="gohu-dimlayer" data-drawer-close aria-hidden="true"></div>';
}

function gohu_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (gohu_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? gohu_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="gohu-base-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function gohu_shell_social(): string
{
    $html = '';
    foreach (gohu_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="gohu-base-sociallinks">' . $html . '</p>' : '';
}

function gohu_shell_foot_bottom(): string
{
    return '<div class="gohu-base-bottom"><p class="gohu-base-prose">© ' . esc_html(gohu_today('Y') . ' ' . gohu_brand() . '. ' . gohu_design('footer_note')) . '</p>'
        . '<nav class="gohu-base-policy" aria-label="Chính sách">' . gohu_menu_links('legal') . '</nav>'
        . '<a class="gohu-base-grow" href="#main" aria-label="Lên đầu trang">' . gohu_icon('up') . '</a></div>';
}

function gohu_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = gohu_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(gohu_url($key)) . '" class="' . trim(($key === 'stream' ? 'gohu-has-live' : '') . ($on ? ' gohu-has-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . gohu_icon(GOHU_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="gohu-thumbbar" aria-label="Lối tắt">' . $html . '<button type="button" class="gohu-navlist-turnbtn" aria-controls="gohu-siding" aria-expanded="false">' . gohu_icon('menu') . '<span>Menu</span></button></nav>';
}
