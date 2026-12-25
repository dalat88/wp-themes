<?php
defined('ABSPATH') || exit;

function skdc_shell_toggle(): string
{
    return '<button class="skdc-iconbtn skdc-commands-onoff" type="button" aria-controls="skdc-bench" aria-expanded="false" aria-label="Mở menu">' . skdc_icon('menu') . '</button>';
}

function skdc_shell_find(): string
{
    return '<form class="skdc-search" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . skdc_icon('search')
        . '<label class="screen-reader-text" for="skdc-q">Tìm kiếm</label>'
        . '<input id="skdc-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="skdc-related" aria-expanded="false" data-suggest>'
        . '<div class="skdc-related" id="skdc-related" role="region" aria-live="polite" hidden></div></form>';
}

function skdc_shell_tools(): string
{
    $html = '<button class="skdc-iconbtn skdc-upper-kind" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . skdc_icon('moon') . skdc_icon('sun') . '</button>';
    return '<div class="skdc-upper-gear">' . $html . skdc_member_button() . '</div>';
}

function skdc_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' skdc-sta-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (skdc_menu('main') as $item) {
        $main .= $link($item, 'skdc-bench-jump') . skdc_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (skdc_menu_view($item['url']) === 'stream' ? '<i class="skdc-speck" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'skdc-bench-jump skdc-bench-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (skdc_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (skdc_featured() as $id => $l) {
        $cups .= '<a class="skdc-bench-cup' . ($here === $id ? ' skdc-sta-current' : '') . '" href="' . esc_url(skdc_league_url($l)) . '"><span class="skdc-bench-badge">' . skdc_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = skdc_menu_links('top');
    return '<aside class="skdc-bench" id="skdc-bench" aria-label="Điều hướng"><div class="skdc-bench-upperbar">' . skdc_logo('skdc-bench-logotype')
        . '<button class="skdc-iconbtn skdc-bench-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . skdc_icon('close') . '</button></div>'
        . '<div class="skdc-bench-glide"><nav class="skdc-bench-compass" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="skdc-bench-chapter" aria-labelledby="skdc-rail-cups"><h2 class="skdc-bench-caption" id="skdc-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="skdc-bench-chapter skdc-bench-infobox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="skdc-bench-sole"><button class="skdc-skinbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . skdc_icon('moon') . skdc_icon('sun')
        . '<span class="skdc-skinbtn-dark">Giao diện tối</span><span class="skdc-skinbtn-light">Giao diện sáng</span></button><span class="skdc-bench-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="skdc-screenlayer" data-drawer-close aria-hidden="true"></div>';
}

function skdc_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (skdc_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? skdc_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="skdc-sole-lane" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function skdc_shell_social(): string
{
    $html = '';
    foreach (skdc_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="skdc-sole-sociallinks">' . $html . '</p>' : '';
}

function skdc_shell_foot_bottom(): string
{
    return '<div class="skdc-sole-bottom"><p class="skdc-sole-passage">© ' . esc_html(skdc_today('Y') . ' ' . skdc_brand() . '. ' . skdc_design('footer_note')) . '</p>'
        . '<nav class="skdc-sole-rules" aria-label="Chính sách">' . skdc_menu_links('legal') . '</nav>'
        . '<a class="skdc-sole-ascend" href="#main" aria-label="Lên đầu trang">' . skdc_icon('up') . '</a></div>';
}

function skdc_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = skdc_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(skdc_url($key)) . '" class="' . trim(($key === 'stream' ? 'skdc-sta-live' : '') . ($on ? ' skdc-sta-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . skdc_icon(SKDC_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="skdc-dockbar" aria-label="Lối tắt">' . $html . '<button type="button" class="skdc-commands-onoff" aria-controls="skdc-bench" aria-expanded="false">' . skdc_icon('menu') . '<span>Menu</span></button></nav>';
}
