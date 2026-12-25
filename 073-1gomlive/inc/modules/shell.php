<?php
defined('ABSPATH') || exit;

function gml_shell_toggle(): string
{
    return '<button class="gml-signbtn gml-navlist-onoff" type="button" aria-controls="gml-sidestrip" aria-expanded="false" aria-label="Mở menu">' . gml_icon('menu') . '</button>';
}

function gml_shell_find(): string
{
    return '<form class="gml-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . gml_icon('search')
        . '<label class="screen-reader-text" for="gml-q">Tìm kiếm</label>'
        . '<input id="gml-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="gml-related" aria-expanded="false" data-suggest>'
        . '<div class="gml-related" id="gml-related" role="region" aria-live="polite" hidden></div></form>';
}

function gml_shell_tools(): string
{
    $html = '<button class="gml-signbtn gml-summit-method" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . gml_icon('moon') . gml_icon('sun') . '</button>';
    return '<div class="gml-summit-helpers">' . $html . gml_member_button() . '</div>';
}

function gml_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' gml-at-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (gml_menu('main') as $item) {
        $main .= $link($item, 'gml-sidestrip-jump') . gml_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (gml_menu_view($item['url']) === 'stream' ? '<i class="gml-blip" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'gml-sidestrip-jump gml-sidestrip-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (gml_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (gml_featured() as $id => $l) {
        $cups .= '<a class="gml-sidestrip-cup' . ($here === $id ? ' gml-at-current' : '') . '" href="' . esc_url(gml_league_url($l)) . '"><span class="gml-sidestrip-shield">' . gml_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = gml_menu_links('top');
    return '<aside class="gml-sidestrip" id="gml-sidestrip" aria-label="Điều hướng"><div class="gml-sidestrip-heading">' . gml_logo('gml-sidestrip-logotype')
        . '<button class="gml-signbtn gml-sidestrip-dismiss" type="button" data-drawer-close aria-label="Đóng menu">' . gml_icon('close') . '</button></div>'
        . '<div class="gml-sidestrip-slider"><nav class="gml-sidestrip-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="gml-sidestrip-region" aria-labelledby="gml-rail-cups"><h2 class="gml-sidestrip-titlebit" id="gml-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="gml-sidestrip-region gml-sidestrip-summary" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="gml-sidestrip-tailend"><button class="gml-tonebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . gml_icon('moon') . gml_icon('sun')
        . '<span class="gml-tonebtn-dark">Giao diện tối</span><span class="gml-tonebtn-light">Giao diện sáng</span></button><span class="gml-sidestrip-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="gml-dimlayer" data-drawer-close aria-hidden="true"></div>';
}

function gml_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (gml_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? gml_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="gml-tailend-column" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function gml_shell_social(): string
{
    $html = '';
    foreach (gml_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="gml-tailend-contacts">' . $html . '</p>' : '';
}

function gml_shell_foot_bottom(): string
{
    return '<div class="gml-tailend-bottom"><p class="gml-tailend-wording">© ' . esc_html(gml_today('Y') . ' ' . gml_brand() . '. ' . gml_design('footer_note')) . '</p>'
        . '<nav class="gml-tailend-rules" aria-label="Chính sách">' . gml_menu_links('legal') . '</nav>'
        . '<a class="gml-tailend-rise" href="#main" aria-label="Lên đầu trang">' . gml_icon('up') . '</a></div>';
}

function gml_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = gml_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(gml_url($key)) . '" class="' . trim(($key === 'stream' ? 'gml-at-live' : '') . ($on ? ' gml-at-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . gml_icon(GML_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="gml-bottombar" aria-label="Lối tắt">' . $html . '<button type="button" class="gml-navlist-onoff" aria-controls="gml-sidestrip" aria-expanded="false">' . gml_icon('menu') . '<span>Menu</span></button></nav>';
}
