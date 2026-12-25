<?php
defined('ABSPATH') || exit;

function skb_shell_toggle(): string
{
    return '<button class="skb-iconbtn skb-navlist-switchbtn" type="button" aria-controls="skb-balcony" aria-expanded="false" aria-label="Mở menu">' . skb_icon('menu') . '</button>';
}

function skb_shell_find(): string
{
    return '<form class="skb-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . skb_icon('search')
        . '<label class="screen-reader-text" for="skb-q">Tìm kiếm</label>'
        . '<input id="skb-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="skb-recommend" aria-expanded="false" data-suggest>'
        . '<div class="skb-recommend" id="skb-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function skb_shell_tools(): string
{
    $html = '<button class="skb-iconbtn skb-high-manner" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . skb_icon('moon') . skb_icon('sun') . '</button>';
    return '<div class="skb-high-utilities">' . $html . skb_member_button() . '</div>';
}

function skb_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' skb-as-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (skb_menu('main') as $item) {
        $main .= $link($item, 'skb-balcony-jump') . skb_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (skb_menu_view($item['url']) === 'stream' ? '<i class="skb-bullet" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'skb-balcony-jump skb-balcony-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (skb_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (skb_featured() as $id => $l) {
        $cups .= '<a class="skb-balcony-cup' . ($here === $id ? ' skb-as-current' : '') . '" href="' . esc_url(skb_league_url($l)) . '"><span class="skb-balcony-clubmark">' . skb_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = skb_menu_links('top');
    return '<aside class="skb-balcony" id="skb-balcony" aria-label="Điều hướng"><div class="skb-balcony-heading">' . skb_logo('skb-balcony-emblem')
        . '<button class="skb-iconbtn skb-balcony-exit" type="button" data-drawer-close aria-label="Đóng menu">' . skb_icon('close') . '</button></div>'
        . '<div class="skb-balcony-swipe"><nav class="skb-balcony-compass" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="skb-balcony-partbox" aria-labelledby="skb-rail-cups"><h2 class="skb-balcony-caption" id="skb-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="skb-balcony-partbox skb-balcony-facts" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="skb-balcony-tailend"><button class="skb-skinbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . skb_icon('moon') . skb_icon('sun')
        . '<span class="skb-skinbtn-dark">Giao diện tối</span><span class="skb-skinbtn-light">Giao diện sáng</span></button><span class="skb-balcony-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="skb-shadebox" data-drawer-close aria-hidden="true"></div>';
}

function skb_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (skb_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? skb_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="skb-tailend-colbox" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function skb_shell_social(): string
{
    $html = '';
    foreach (skb_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="skb-tailend-networks">' . $html . '</p>' : '';
}

function skb_shell_foot_bottom(): string
{
    return '<div class="skb-tailend-bottom"><p class="skb-tailend-content">© ' . esc_html(skb_today('Y') . ' ' . skb_brand() . '. ' . skb_design('footer_note')) . '</p>'
        . '<nav class="skb-tailend-lawful" aria-label="Chính sách">' . skb_menu_links('legal') . '</nav>'
        . '<a class="skb-tailend-grow" href="#main" aria-label="Lên đầu trang">' . skb_icon('up') . '</a></div>';
}

function skb_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = skb_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(skb_url($key)) . '" class="' . trim(($key === 'stream' ? 'skb-as-live' : '') . ($on ? ' skb-as-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . skb_icon(SKB_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="skb-bottomnav" aria-label="Lối tắt">' . $html . '<button type="button" class="skb-navlist-switchbtn" aria-controls="skb-balcony" aria-expanded="false">' . skb_icon('menu') . '<span>Menu</span></button></nav>';
}
