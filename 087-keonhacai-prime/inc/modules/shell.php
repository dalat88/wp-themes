<?php
defined('ABSPATH') || exit;

function knpr_shell_toggle(): string
{
    return '<button class="knpr-glyphbtn knpr-dropdown-onoff" type="button" aria-controls="knpr-bench" aria-expanded="false" aria-label="Mở menu">' . knpr_icon('menu') . '</button>';
}

function knpr_shell_find(): string
{
    return '<form class="knpr-discover" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . knpr_icon('search')
        . '<label class="screen-reader-text" for="knpr-q">Tìm kiếm</label>'
        . '<input id="knpr-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="knpr-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="knpr-relatedbox" id="knpr-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function knpr_shell_tools(): string
{
    $html = '<button class="knpr-glyphbtn knpr-apex-setup" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knpr_icon('moon') . knpr_icon('sun') . '</button>';
    return '<div class="knpr-apex-helpers">' . $html . knpr_member_button() . '</div>';
}

function knpr_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' knpr-st-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (knpr_menu('main') as $item) {
        $main .= $link($item, 'knpr-bench-jump') . knpr_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (knpr_menu_view($item['url']) === 'stream' ? '<i class="knpr-pin" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'knpr-bench-jump knpr-bench-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (knpr_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (knpr_featured() as $id => $l) {
        $cups .= '<a class="knpr-bench-cup' . ($here === $id ? ' knpr-st-current' : '') . '" href="' . esc_url(knpr_league_url($l)) . '"><span class="knpr-bench-shield">' . knpr_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = knpr_menu_links('top');
    return '<aside class="knpr-bench" id="knpr-bench" aria-label="Điều hướng"><div class="knpr-bench-titlebar">' . knpr_logo('knpr-bench-symbol')
        . '<button class="knpr-glyphbtn knpr-bench-exit" type="button" data-drawer-close aria-label="Đóng menu">' . knpr_icon('close') . '</button></div>'
        . '<div class="knpr-bench-overflow"><nav class="knpr-bench-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="knpr-bench-partbox" aria-labelledby="knpr-rail-cups"><h2 class="knpr-bench-namebox" id="knpr-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="knpr-bench-partbox knpr-bench-infobox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="knpr-bench-ground"><button class="knpr-daynight" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knpr_icon('moon') . knpr_icon('sun')
        . '<span class="knpr-daynight-dark">Giao diện tối</span><span class="knpr-daynight-light">Giao diện sáng</span></button><span class="knpr-bench-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="knpr-mask" data-drawer-close aria-hidden="true"></div>';
}

function knpr_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (knpr_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? knpr_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="knpr-ground-column" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function knpr_shell_social(): string
{
    $html = '';
    foreach (knpr_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="knpr-ground-community">' . $html . '</p>' : '';
}

function knpr_shell_foot_bottom(): string
{
    return '<div class="knpr-ground-bottom"><p class="knpr-ground-content">© ' . esc_html(knpr_today('Y') . ' ' . knpr_brand() . '. ' . knpr_design('footer_note')) . '</p>'
        . '<nav class="knpr-ground-notices" aria-label="Chính sách">' . knpr_menu_links('legal') . '</nav>'
        . '<a class="knpr-ground-grow" href="#main" aria-label="Lên đầu trang">' . knpr_icon('up') . '</a></div>';
}

function knpr_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = knpr_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(knpr_url($key)) . '" class="' . trim(($key === 'stream' ? 'knpr-st-live' : '') . ($on ? ' knpr-st-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . knpr_icon(KNPR_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="knpr-dockbar" aria-label="Lối tắt">' . $html . '<button type="button" class="knpr-dropdown-onoff" aria-controls="knpr-bench" aria-expanded="false">' . knpr_icon('menu') . '<span>Menu</span></button></nav>';
}
