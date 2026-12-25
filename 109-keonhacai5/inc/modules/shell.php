<?php
defined('ABSPATH') || exit;

function knm_shell_toggle(): string
{
    return '<button class="knm-minibtn knm-menulist-flipbtn" type="button" aria-controls="knm-siding" aria-expanded="false" aria-label="Mở menu">' . knm_icon('menu') . '</button>';
}

function knm_shell_find(): string
{
    return '<form class="knm-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . knm_icon('search')
        . '<label class="screen-reader-text" for="knm-q">Tìm kiếm</label>'
        . '<input id="knm-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="knm-propose" aria-expanded="false" data-suggest>'
        . '<div class="knm-propose" id="knm-propose" role="region" aria-live="polite" hidden></div></form>';
}

function knm_shell_tools(): string
{
    $html = '<button class="knm-minibtn knm-upper-setup" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knm_icon('moon') . knm_icon('sun') . '</button>';
    return '<div class="knm-upper-utilities">' . $html . knm_member_button() . '</div>';
}

function knm_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' knm-by-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (knm_menu('main') as $item) {
        $main .= $link($item, 'knm-siding-hyperlink') . knm_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (knm_menu_view($item['url']) === 'stream' ? '<i class="knm-bullet" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'knm-siding-hyperlink knm-siding-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (knm_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (knm_featured() as $id => $l) {
        $cups .= '<a class="knm-siding-cup' . ($here === $id ? ' knm-by-current' : '') . '" href="' . esc_url(knm_league_url($l)) . '"><span class="knm-siding-insignia">' . knm_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = knm_menu_links('top');
    return '<aside class="knm-siding" id="knm-siding" aria-label="Điều hướng"><div class="knm-siding-crown">' . knm_logo('knm-siding-trademark')
        . '<button class="knm-minibtn knm-siding-exit" type="button" data-drawer-close aria-label="Đóng menu">' . knm_icon('close') . '</button></div>'
        . '<div class="knm-siding-swipe"><nav class="knm-siding-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="knm-siding-sector" aria-labelledby="knm-rail-cups"><h2 class="knm-siding-lettering" id="knm-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="knm-siding-sector knm-siding-summary" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="knm-siding-underside"><button class="knm-themebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knm_icon('moon') . knm_icon('sun')
        . '<span class="knm-themebtn-dark">Giao diện tối</span><span class="knm-themebtn-light">Giao diện sáng</span></button><span class="knm-siding-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="knm-dimlayer" data-drawer-close aria-hidden="true"></div>';
}

function knm_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (knm_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? knm_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="knm-underside-pillar" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function knm_shell_social(): string
{
    $html = '';
    foreach (knm_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="knm-underside-networks">' . $html . '</p>' : '';
}

function knm_shell_foot_bottom(): string
{
    return '<div class="knm-underside-bottom"><p class="knm-underside-wording">© ' . esc_html(knm_today('Y') . ' ' . knm_brand() . '. ' . knm_design('footer_note')) . '</p>'
        . '<nav class="knm-underside-notices" aria-label="Chính sách">' . knm_menu_links('legal') . '</nav>'
        . '<a class="knm-underside-higher" href="#main" aria-label="Lên đầu trang">' . knm_icon('up') . '</a></div>';
}

function knm_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = knm_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(knm_url($key)) . '" class="' . trim(($key === 'stream' ? 'knm-by-live' : '') . ($on ? ' knm-by-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . knm_icon(KNM_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="knm-bottomnav" aria-label="Lối tắt">' . $html . '<button type="button" class="knm-menulist-flipbtn" aria-controls="knm-siding" aria-expanded="false">' . knm_icon('menu') . '<span>Menu</span></button></nav>';
}
