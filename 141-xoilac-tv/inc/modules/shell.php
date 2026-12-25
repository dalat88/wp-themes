<?php
defined('ABSPATH') || exit;

function xlt_shell_toggle(): string
{
    return '<button class="xlt-signbtn xlt-menulist-turnbtn" type="button" aria-controls="xlt-column" aria-expanded="false" aria-label="Mở menu">' . xlt_icon('menu') . '</button>';
}

function xlt_shell_find(): string
{
    return '<form class="xlt-lookup" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . xlt_icon('search')
        . '<label class="screen-reader-text" for="xlt-q">Tìm kiếm</label>'
        . '<input id="xlt-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="xlt-related" aria-expanded="false" data-suggest>'
        . '<div class="xlt-related" id="xlt-related" role="region" aria-live="polite" hidden></div></form>';
}

function xlt_shell_tools(): string
{
    $html = '<button class="xlt-signbtn xlt-apex-modality" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . xlt_icon('moon') . xlt_icon('sun') . '</button>';
    return '<div class="xlt-apex-gear">' . $html . xlt_member_button() . '</div>';
}

function xlt_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' xlt-by-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (xlt_menu('main') as $item) {
        $main .= $link($item, 'xlt-column-url') . xlt_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (xlt_menu_view($item['url']) === 'stream' ? '<i class="xlt-spot" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'xlt-column-url xlt-column-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (xlt_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (xlt_featured() as $id => $l) {
        $cups .= '<a class="xlt-column-cup' . ($here === $id ? ' xlt-by-current' : '') . '" href="' . esc_url(xlt_league_url($l)) . '"><span class="xlt-column-badge">' . xlt_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = xlt_menu_links('top');
    return '<aside class="xlt-column" id="xlt-column" aria-label="Điều hướng"><div class="xlt-column-frontline">' . xlt_logo('xlt-column-emblem')
        . '<button class="xlt-signbtn xlt-column-closing" type="button" data-drawer-close aria-label="Đóng menu">' . xlt_icon('close') . '</button></div>'
        . '<div class="xlt-column-glide"><nav class="xlt-column-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="xlt-column-sector" aria-labelledby="xlt-rail-cups"><h2 class="xlt-column-legend" id="xlt-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="xlt-column-sector xlt-column-facts" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="xlt-column-tailend"><button class="xlt-daynight" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . xlt_icon('moon') . xlt_icon('sun')
        . '<span class="xlt-daynight-dark">Giao diện tối</span><span class="xlt-daynight-light">Giao diện sáng</span></button><span class="xlt-column-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="xlt-screenlayer" data-drawer-close aria-hidden="true"></div>';
}

function xlt_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (xlt_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? xlt_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="xlt-tailend-stackcol" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function xlt_shell_social(): string
{
    $html = '';
    foreach (xlt_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="xlt-tailend-sociallinks">' . $html . '</p>' : '';
}

function xlt_shell_foot_bottom(): string
{
    return '<div class="xlt-tailend-bottom"><p class="xlt-tailend-wording">© ' . esc_html(xlt_today('Y') . ' ' . xlt_brand() . '. ' . xlt_design('footer_note')) . '</p>'
        . '<nav class="xlt-tailend-lawful" aria-label="Chính sách">' . xlt_menu_links('legal') . '</nav>'
        . '<a class="xlt-tailend-rise" href="#main" aria-label="Lên đầu trang">' . xlt_icon('up') . '</a></div>';
}

function xlt_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = xlt_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(xlt_url($key)) . '" class="' . trim(($key === 'stream' ? 'xlt-by-live' : '') . ($on ? ' xlt-by-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . xlt_icon(XLT_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="xlt-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="xlt-menulist-turnbtn" aria-controls="xlt-column" aria-expanded="false">' . xlt_icon('menu') . '<span>Menu</span></button></nav>';
}
