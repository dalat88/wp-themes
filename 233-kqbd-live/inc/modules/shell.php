<?php
defined('ABSPATH') || exit;

function kql_shell_toggle(): string
{
    return '<button class="kql-iconbtn kql-dropdown-switchbtn" type="button" aria-controls="kql-sidecol" aria-expanded="false" aria-label="Mở menu">' . kql_icon('menu') . '</button>';
}

function kql_shell_find(): string
{
    return '<form class="kql-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . kql_icon('search')
        . '<label class="screen-reader-text" for="kql-q">Tìm kiếm</label>'
        . '<input id="kql-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="kql-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="kql-relatedbox" id="kql-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function kql_shell_tools(): string
{
    $html = '<button class="kql-iconbtn kql-summit-modality" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kql_icon('moon') . kql_icon('sun') . '</button>';
    return '<div class="kql-summit-helpers">' . $html . kql_member_button() . '</div>';
}

function kql_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' kql-with-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (kql_menu('main') as $item) {
        $main .= $link($item, 'kql-sidecol-jump') . kql_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (kql_menu_view($item['url']) === 'stream' ? '<i class="kql-speck" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'kql-sidecol-jump kql-sidecol-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (kql_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (kql_featured() as $id => $l) {
        $cups .= '<a class="kql-sidecol-cup' . ($here === $id ? ' kql-with-current' : '') . '" href="' . esc_url(kql_league_url($l)) . '"><span class="kql-sidecol-shield">' . kql_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = kql_menu_links('top');
    return '<aside class="kql-sidecol" id="kql-sidecol" aria-label="Điều hướng"><div class="kql-sidecol-heading">' . kql_logo('kql-sidecol-trademark')
        . '<button class="kql-iconbtn kql-sidecol-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . kql_icon('close') . '</button></div>'
        . '<div class="kql-sidecol-overflow"><nav class="kql-sidecol-compass" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="kql-sidecol-section" aria-labelledby="kql-rail-cups"><h2 class="kql-sidecol-legend" id="kql-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="kql-sidecol-section kql-sidecol-data" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="kql-sidecol-underside"><button class="kql-themebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kql_icon('moon') . kql_icon('sun')
        . '<span class="kql-themebtn-dark">Giao diện tối</span><span class="kql-themebtn-light">Giao diện sáng</span></button><span class="kql-sidecol-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="kql-mask" data-drawer-close aria-hidden="true"></div>';
}

function kql_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (kql_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? kql_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="kql-underside-column" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function kql_shell_social(): string
{
    $html = '';
    foreach (kql_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="kql-underside-contacts">' . $html . '</p>' : '';
}

function kql_shell_foot_bottom(): string
{
    return '<div class="kql-underside-bottom"><p class="kql-underside-wording">© ' . esc_html(kql_today('Y') . ' ' . kql_brand() . '. ' . kql_design('footer_note')) . '</p>'
        . '<nav class="kql-underside-notices" aria-label="Chính sách">' . kql_menu_links('legal') . '</nav>'
        . '<a class="kql-underside-grow" href="#main" aria-label="Lên đầu trang">' . kql_icon('up') . '</a></div>';
}

function kql_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = kql_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(kql_url($key)) . '" class="' . trim(($key === 'stream' ? 'kql-with-live' : '') . ($on ? ' kql-with-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . kql_icon(KQL_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="kql-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="kql-dropdown-switchbtn" aria-controls="kql-sidecol" aria-expanded="false">' . kql_icon('menu') . '<span>Menu</span></button></nav>';
}
