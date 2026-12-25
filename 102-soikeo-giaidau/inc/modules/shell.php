<?php
defined('ABSPATH') || exit;

function skgd_shell_toggle(): string
{
    return '<button class="skgd-roundbtn skgd-menubox-onoff" type="button" aria-controls="skgd-lateral" aria-expanded="false" aria-label="Mở menu">' . skgd_icon('menu') . '</button>';
}

function skgd_shell_find(): string
{
    return '<form class="skgd-searchbox" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . skgd_icon('search')
        . '<label class="screen-reader-text" for="skgd-q">Tìm kiếm</label>'
        . '<input id="skgd-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="skgd-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="skgd-relatedbox" id="skgd-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function skgd_shell_tools(): string
{
    $html = '<button class="skgd-roundbtn skgd-high-manner" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . skgd_icon('moon') . skgd_icon('sun') . '</button>';
    return '<div class="skgd-high-utilities">' . $html . skgd_member_button() . '</div>';
}

function skgd_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' skgd-as-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (skgd_menu('main') as $item) {
        $main .= $link($item, 'skgd-lateral-ref') . skgd_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (skgd_menu_view($item['url']) === 'stream' ? '<i class="skgd-spot" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'skgd-lateral-ref skgd-lateral-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (skgd_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (skgd_featured() as $id => $l) {
        $cups .= '<a class="skgd-lateral-cup' . ($here === $id ? ' skgd-as-current' : '') . '" href="' . esc_url(skgd_league_url($l)) . '"><span class="skgd-lateral-insignia">' . skgd_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = skgd_menu_links('top');
    return '<aside class="skgd-lateral" id="skgd-lateral" aria-label="Điều hướng"><div class="skgd-lateral-frontline">' . skgd_logo('skgd-lateral-symbol')
        . '<button class="skgd-roundbtn skgd-lateral-shut" type="button" data-drawer-close aria-label="Đóng menu">' . skgd_icon('close') . '</button></div>'
        . '<div class="skgd-lateral-overflow"><nav class="skgd-lateral-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="skgd-lateral-chapter" aria-labelledby="skgd-rail-cups"><h2 class="skgd-lateral-titlebit" id="skgd-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="skgd-lateral-chapter skgd-lateral-details" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="skgd-lateral-sole"><button class="skgd-daynight" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . skgd_icon('moon') . skgd_icon('sun')
        . '<span class="skgd-daynight-dark">Giao diện tối</span><span class="skgd-daynight-light">Giao diện sáng</span></button><span class="skgd-lateral-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="skgd-shadebox" data-drawer-close aria-hidden="true"></div>';
}

function skgd_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (skgd_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? skgd_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="skgd-sole-lane" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function skgd_shell_social(): string
{
    $html = '';
    foreach (skgd_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="skgd-sole-community">' . $html . '</p>' : '';
}

function skgd_shell_foot_bottom(): string
{
    return '<div class="skgd-sole-bottom"><p class="skgd-sole-writing">© ' . esc_html(skgd_today('Y') . ' ' . skgd_brand() . '. ' . skgd_design('footer_note')) . '</p>'
        . '<nav class="skgd-sole-terms" aria-label="Chính sách">' . skgd_menu_links('legal') . '</nav>'
        . '<a class="skgd-sole-ascend" href="#main" aria-label="Lên đầu trang">' . skgd_icon('up') . '</a></div>';
}

function skgd_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = skgd_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(skgd_url($key)) . '" class="' . trim(($key === 'stream' ? 'skgd-as-live' : '') . ($on ? ' skgd-as-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . skgd_icon(SKGD_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="skgd-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="skgd-menubox-onoff" aria-controls="skgd-lateral" aria-expanded="false">' . skgd_icon('menu') . '<span>Menu</span></button></nav>';
}
