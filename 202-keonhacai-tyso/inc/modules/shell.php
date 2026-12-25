<?php
defined('ABSPATH') || exit;

function knlv_shell_toggle(): string
{
    return '<button class="knlv-tinybtn knlv-dropdown-onoff" type="button" aria-controls="knlv-sidecol" aria-expanded="false" aria-label="Mở menu">' . knlv_icon('menu') . '</button>';
}

function knlv_shell_find(): string
{
    return '<form class="knlv-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . knlv_icon('search')
        . '<label class="screen-reader-text" for="knlv-q">Tìm kiếm</label>'
        . '<input id="knlv-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="knlv-propose" aria-expanded="false" data-suggest>'
        . '<div class="knlv-propose" id="knlv-propose" role="region" aria-live="polite" hidden></div></form>';
}

function knlv_shell_tools(): string
{
    $html = '<button class="knlv-tinybtn knlv-apex-style" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knlv_icon('moon') . knlv_icon('sun') . '</button>';
    return '<div class="knlv-apex-toolkit">' . $html . knlv_member_button() . '</div>';
}

function knlv_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' knlv-so-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (knlv_menu('main') as $item) {
        $main .= $link($item, 'knlv-sidecol-anchor') . knlv_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (knlv_menu_view($item['url']) === 'stream' ? '<i class="knlv-bullet" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'knlv-sidecol-anchor knlv-sidecol-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (knlv_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (knlv_featured() as $id => $l) {
        $cups .= '<a class="knlv-sidecol-cup' . ($here === $id ? ' knlv-so-current' : '') . '" href="' . esc_url(knlv_league_url($l)) . '"><span class="knlv-sidecol-insignia">' . knlv_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = knlv_menu_links('top');
    return '<aside class="knlv-sidecol" id="knlv-sidecol" aria-label="Điều hướng"><div class="knlv-sidecol-caption">' . knlv_logo('knlv-sidecol-symbol')
        . '<button class="knlv-tinybtn knlv-sidecol-closing" type="button" data-drawer-close aria-label="Đóng menu">' . knlv_icon('close') . '</button></div>'
        . '<div class="knlv-sidecol-roll"><nav class="knlv-sidecol-pilot" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="knlv-sidecol-chapter" aria-labelledby="knlv-rail-cups"><h2 class="knlv-sidecol-tagtext" id="knlv-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="knlv-sidecol-chapter knlv-sidecol-infobox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="knlv-sidecol-tailend"><button class="knlv-lightbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knlv_icon('moon') . knlv_icon('sun')
        . '<span class="knlv-lightbtn-dark">Giao diện tối</span><span class="knlv-lightbtn-light">Giao diện sáng</span></button><span class="knlv-sidecol-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="knlv-mask" data-drawer-close aria-hidden="true"></div>';
}

function knlv_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (knlv_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? knlv_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="knlv-tailend-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function knlv_shell_social(): string
{
    $html = '';
    foreach (knlv_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="knlv-tailend-networks">' . $html . '</p>' : '';
}

function knlv_shell_foot_bottom(): string
{
    return '<div class="knlv-tailend-bottom"><p class="knlv-tailend-prose">© ' . esc_html(knlv_today('Y') . ' ' . knlv_brand() . '. ' . knlv_design('footer_note')) . '</p>'
        . '<nav class="knlv-tailend-policy" aria-label="Chính sách">' . knlv_menu_links('legal') . '</nav>'
        . '<a class="knlv-tailend-gain" href="#main" aria-label="Lên đầu trang">' . knlv_icon('up') . '</a></div>';
}

function knlv_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = knlv_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(knlv_url($key)) . '" class="' . trim(($key === 'stream' ? 'knlv-so-live' : '') . ($on ? ' knlv-so-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . knlv_icon(KNLV_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="knlv-dockbar" aria-label="Lối tắt">' . $html . '<button type="button" class="knlv-dropdown-onoff" aria-controls="knlv-sidecol" aria-expanded="false">' . knlv_icon('menu') . '<span>Menu</span></button></nav>';
}
