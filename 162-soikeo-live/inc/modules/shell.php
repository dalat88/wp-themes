<?php
defined('ABSPATH') || exit;

function sklv_shell_toggle(): string
{
    return '<button class="sklv-tinybtn sklv-navlist-togglebox" type="button" aria-controls="sklv-balcony" aria-expanded="false" aria-label="Mở menu">' . sklv_icon('menu') . '</button>';
}

function sklv_shell_find(): string
{
    return '<form class="sklv-searchbox" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . sklv_icon('search')
        . '<label class="screen-reader-text" for="sklv-q">Tìm kiếm</label>'
        . '<input id="sklv-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="sklv-propose" aria-expanded="false" data-suggest>'
        . '<div class="sklv-propose" id="sklv-propose" role="region" aria-live="polite" hidden></div></form>';
}

function sklv_shell_tools(): string
{
    $html = '<button class="sklv-tinybtn sklv-high-setup" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . sklv_icon('moon') . sklv_icon('sun') . '</button>';
    return '<div class="sklv-high-helpers">' . $html . sklv_member_button() . '</div>';
}

function sklv_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' sklv-at-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (sklv_menu('main') as $item) {
        $main .= $link($item, 'sklv-balcony-anchor') . sklv_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (sklv_menu_view($item['url']) === 'stream' ? '<i class="sklv-blip" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'sklv-balcony-anchor sklv-balcony-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (sklv_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (sklv_featured() as $id => $l) {
        $cups .= '<a class="sklv-balcony-cup' . ($here === $id ? ' sklv-at-current' : '') . '" href="' . esc_url(sklv_league_url($l)) . '"><span class="sklv-balcony-insignia">' . sklv_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = sklv_menu_links('top');
    return '<aside class="sklv-balcony" id="sklv-balcony" aria-label="Điều hướng"><div class="sklv-balcony-crown">' . sklv_logo('sklv-balcony-crestmark')
        . '<button class="sklv-tinybtn sklv-balcony-closing" type="button" data-drawer-close aria-label="Đóng menu">' . sklv_icon('close') . '</button></div>'
        . '<div class="sklv-balcony-overflow"><nav class="sklv-balcony-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="sklv-balcony-area" aria-labelledby="sklv-rail-cups"><h2 class="sklv-balcony-titlebit" id="sklv-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="sklv-balcony-area sklv-balcony-facts" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="sklv-balcony-bedrock"><button class="sklv-skinbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . sklv_icon('moon') . sklv_icon('sun')
        . '<span class="sklv-skinbtn-dark">Giao diện tối</span><span class="sklv-skinbtn-light">Giao diện sáng</span></button><span class="sklv-balcony-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="sklv-mask" data-drawer-close aria-hidden="true"></div>';
}

function sklv_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (sklv_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? sklv_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="sklv-bedrock-lane" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function sklv_shell_social(): string
{
    $html = '';
    foreach (sklv_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="sklv-bedrock-contacts">' . $html . '</p>' : '';
}

function sklv_shell_foot_bottom(): string
{
    return '<div class="sklv-bedrock-bottom"><p class="sklv-bedrock-content">© ' . esc_html(sklv_today('Y') . ' ' . sklv_brand() . '. ' . sklv_design('footer_note')) . '</p>'
        . '<nav class="sklv-bedrock-lawful" aria-label="Chính sách">' . sklv_menu_links('legal') . '</nav>'
        . '<a class="sklv-bedrock-climb" href="#main" aria-label="Lên đầu trang">' . sklv_icon('up') . '</a></div>';
}

function sklv_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = sklv_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(sklv_url($key)) . '" class="' . trim(($key === 'stream' ? 'sklv-at-live' : '') . ($on ? ' sklv-at-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . sklv_icon(SKLV_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="sklv-thumbbar" aria-label="Lối tắt">' . $html . '<button type="button" class="sklv-navlist-togglebox" aria-controls="sklv-balcony" aria-expanded="false">' . sklv_icon('menu') . '<span>Menu</span></button></nav>';
}
