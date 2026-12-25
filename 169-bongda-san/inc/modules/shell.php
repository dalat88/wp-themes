<?php
defined('ABSPATH') || exit;

function bzsa_shell_bar(): string
{
    return '<div class="bzsa-ledge"><div class="bzsa-ledge-inbox"><span class="bzsa-ledge-date">' . esc_html(bzsa_date_label(bzsa_today())) . ' · GMT+7</span><nav class="bzsa-ledge-pointers" aria-label="Liên kết nhanh">' . bzsa_menu_links('top') . '</nav></div></div>';
}

function bzsa_shell_leagues(): string
{
    $here = (int) (bzsa_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (bzsa_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(bzsa_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . bzsa_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="bzsa-cups" aria-label="Giải đấu hàng đầu"><div class="bzsa-cups-inbox">' . $html . '</div></nav>';
}

function bzsa_shell_toggle(): string
{
    return '<button class="bzsa-minibtn bzsa-menubox-swapbtn" type="button" aria-controls="bzsa-balcony" aria-expanded="false" aria-label="Mở menu">' . bzsa_icon('menu') . '</button>';
}

function bzsa_shell_find(): string
{
    return '<form class="bzsa-discover" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . bzsa_icon('search')
        . '<label class="screen-reader-text" for="bzsa-q">Tìm kiếm</label>'
        . '<input id="bzsa-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="bzsa-propose" aria-expanded="false" data-suggest>'
        . '<div class="bzsa-propose" id="bzsa-propose" role="region" aria-live="polite" hidden></div></form>';
}

function bzsa_shell_tools(): string
{
    $html = '<button class="bzsa-minibtn bzsa-apex-manner" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bzsa_icon('moon') . bzsa_icon('sun') . '</button>';
    return '<div class="bzsa-apex-kit">' . $html . bzsa_member_button() . '</div>';
}

function bzsa_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' bzsa-st-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (bzsa_menu('main') as $item) {
        $main .= $link($item, 'bzsa-balcony-ref') . bzsa_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (bzsa_menu_view($item['url']) === 'stream' ? '<i class="bzsa-spot" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'bzsa-balcony-ref bzsa-balcony-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (bzsa_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (bzsa_featured() as $id => $l) {
        $cups .= '<a class="bzsa-balcony-cup' . ($here === $id ? ' bzsa-st-current' : '') . '" href="' . esc_url(bzsa_league_url($l)) . '"><span class="bzsa-balcony-teamlogo">' . bzsa_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = bzsa_menu_links('top');
    return '<aside class="bzsa-balcony" id="bzsa-balcony" aria-label="Điều hướng"><div class="bzsa-balcony-masthead">' . bzsa_logo('bzsa-balcony-badge')
        . '<button class="bzsa-minibtn bzsa-balcony-shut" type="button" data-drawer-close aria-label="Đóng menu">' . bzsa_icon('close') . '</button></div>'
        . '<div class="bzsa-balcony-roll"><nav class="bzsa-balcony-pilot" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="bzsa-balcony-section" aria-labelledby="bzsa-rail-cups"><h2 class="bzsa-balcony-lettering" id="bzsa-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="bzsa-balcony-section bzsa-balcony-summary" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="bzsa-balcony-bottomline"><button class="bzsa-skinbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bzsa_icon('moon') . bzsa_icon('sun')
        . '<span class="bzsa-skinbtn-dark">Giao diện tối</span><span class="bzsa-skinbtn-light">Giao diện sáng</span></button><span class="bzsa-balcony-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="bzsa-shadebox" data-drawer-close aria-hidden="true"></div>';
}

function bzsa_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (bzsa_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? bzsa_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="bzsa-bottomline-pillar" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function bzsa_shell_social(): string
{
    $html = '';
    foreach (bzsa_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="bzsa-bottomline-sociallinks">' . $html . '</p>' : '';
}

function bzsa_shell_foot_bottom(): string
{
    return '<div class="bzsa-bottomline-bottom"><p class="bzsa-bottomline-writing">© ' . esc_html(bzsa_today('Y') . ' ' . bzsa_brand() . '. ' . bzsa_design('footer_note')) . '</p>'
        . '<nav class="bzsa-bottomline-policy" aria-label="Chính sách">' . bzsa_menu_links('legal') . '</nav>'
        . '<a class="bzsa-bottomline-ascend" href="#main" aria-label="Lên đầu trang">' . bzsa_icon('up') . '</a></div>';
}

function bzsa_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = bzsa_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(bzsa_url($key)) . '" class="' . trim(($key === 'stream' ? 'bzsa-st-live' : '') . ($on ? ' bzsa-st-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . bzsa_icon(BZSA_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="bzsa-bottombar" aria-label="Lối tắt">' . $html . '<button type="button" class="bzsa-menubox-swapbtn" aria-controls="bzsa-balcony" aria-expanded="false">' . bzsa_icon('menu') . '<span>Menu</span></button></nav>';
}
