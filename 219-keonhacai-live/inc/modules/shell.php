<?php
defined('ABSPATH') || exit;

function knl_shell_toggle(): string
{
    return '<button class="knl-minibtn knl-menubox-switchbtn" type="button" aria-controls="knl-siding" aria-expanded="false" aria-label="Mở menu">' . knl_icon('menu') . '</button>';
}

function knl_shell_find(): string
{
    return '<form class="knl-discover" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . knl_icon('search')
        . '<label class="screen-reader-text" for="knl-q">Tìm kiếm</label>'
        . '<input id="knl-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="knl-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="knl-relatedbox" id="knl-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function knl_shell_tools(): string
{
    $html = '<button class="knl-minibtn knl-summit-style" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knl_icon('moon') . knl_icon('sun') . '</button>';
    return '<div class="knl-summit-kit">' . $html . knl_member_button() . '</div>';
}

function knl_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' knl-as-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (knl_menu('main') as $item) {
        $main .= $link($item, 'knl-siding-anchor') . knl_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (knl_menu_view($item['url']) === 'stream' ? '<i class="knl-point" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'knl-siding-anchor knl-siding-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (knl_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (knl_featured() as $id => $l) {
        $cups .= '<a class="knl-siding-cup' . ($here === $id ? ' knl-as-current' : '') . '" href="' . esc_url(knl_league_url($l)) . '"><span class="knl-siding-coat">' . knl_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = knl_menu_links('top');
    return '<aside class="knl-siding" id="knl-siding" aria-label="Điều hướng"><div class="knl-siding-heading">' . knl_logo('knl-siding-logotype')
        . '<button class="knl-minibtn knl-siding-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . knl_icon('close') . '</button></div>'
        . '<div class="knl-siding-roll"><nav class="knl-siding-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="knl-siding-sector" aria-labelledby="knl-rail-cups"><h2 class="knl-siding-namebox" id="knl-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="knl-siding-sector knl-siding-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="knl-siding-underside"><button class="knl-themebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knl_icon('moon') . knl_icon('sun')
        . '<span class="knl-themebtn-dark">Giao diện tối</span><span class="knl-themebtn-light">Giao diện sáng</span></button><span class="knl-siding-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="knl-dimlayer" data-drawer-close aria-hidden="true"></div>';
}

function knl_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (knl_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? knl_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="knl-underside-column" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function knl_shell_social(): string
{
    $html = '';
    foreach (knl_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="knl-underside-contacts">' . $html . '</p>' : '';
}

function knl_shell_foot_bottom(): string
{
    return '<div class="knl-underside-bottom"><p class="knl-underside-passage">© ' . esc_html(knl_today('Y') . ' ' . knl_brand() . '. ' . knl_design('footer_note')) . '</p>'
        . '<nav class="knl-underside-rules" aria-label="Chính sách">' . knl_menu_links('legal') . '</nav>'
        . '<a class="knl-underside-gain" href="#main" aria-label="Lên đầu trang">' . knl_icon('up') . '</a></div>';
}

function knl_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = knl_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(knl_url($key)) . '" class="' . trim(($key === 'stream' ? 'knl-as-live' : '') . ($on ? ' knl-as-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . knl_icon(KNL_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="knl-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="knl-menubox-switchbtn" aria-controls="knl-siding" aria-expanded="false">' . knl_icon('menu') . '<span>Menu</span></button></nav>';
}
