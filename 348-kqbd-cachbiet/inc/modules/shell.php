<?php
defined('ABSPATH') || exit;

function kzca_shell_bar(): string
{
    return '<div class="kzca-beam"><div class="kzca-beam-within"><span class="kzca-beam-daycell">' . esc_html(kzca_date_label(kzca_today())) . ' · GMT+7</span><nav class="kzca-beam-anchors" aria-label="Liên kết nhanh">' . kzca_menu_links('top') . '</nav></div></div>';
}

function kzca_shell_leagues(): string
{
    $here = (int) (kzca_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (kzca_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(kzca_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . kzca_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="kzca-cups" aria-label="Giải đấu hàng đầu"><div class="kzca-cups-within">' . $html . '</div></nav>';
}

function kzca_shell_toggle(): string
{
    return '<button class="kzca-minibtn kzca-dropdown-switchbtn" type="button" aria-controls="kzca-lateral" aria-expanded="false" aria-label="Mở menu">' . kzca_icon('menu') . '</button>';
}

function kzca_shell_find(): string
{
    return '<form class="kzca-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . kzca_icon('search')
        . '<label class="screen-reader-text" for="kzca-q">Tìm kiếm</label>'
        . '<input id="kzca-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="kzca-recommend" aria-expanded="false" data-suggest>'
        . '<div class="kzca-recommend" id="kzca-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function kzca_shell_tools(): string
{
    $html = '<button class="kzca-minibtn kzca-apex-modality" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kzca_icon('moon') . kzca_icon('sun') . '</button>';
    return '<div class="kzca-apex-gear">' . $html . kzca_member_button() . '</div>';
}

function kzca_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' kzca-be-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (kzca_menu('main') as $item) {
        $main .= $link($item, 'kzca-lateral-ref') . kzca_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (kzca_menu_view($item['url']) === 'stream' ? '<i class="kzca-point" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'kzca-lateral-ref kzca-lateral-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (kzca_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (kzca_featured() as $id => $l) {
        $cups .= '<a class="kzca-lateral-cup' . ($here === $id ? ' kzca-be-current' : '') . '" href="' . esc_url(kzca_league_url($l)) . '"><span class="kzca-lateral-clubmark">' . kzca_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = kzca_menu_links('top');
    return '<aside class="kzca-lateral" id="kzca-lateral" aria-label="Điều hướng"><div class="kzca-lateral-crown">' . kzca_logo('kzca-lateral-emblem')
        . '<button class="kzca-minibtn kzca-lateral-dismiss" type="button" data-drawer-close aria-label="Đóng menu">' . kzca_icon('close') . '</button></div>'
        . '<div class="kzca-lateral-glide"><nav class="kzca-lateral-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="kzca-lateral-area" aria-labelledby="kzca-rail-cups"><h2 class="kzca-lateral-titlebit" id="kzca-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="kzca-lateral-area kzca-lateral-details" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="kzca-lateral-underside"><button class="kzca-skinbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kzca_icon('moon') . kzca_icon('sun')
        . '<span class="kzca-skinbtn-dark">Giao diện tối</span><span class="kzca-skinbtn-light">Giao diện sáng</span></button><span class="kzca-lateral-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="kzca-shadebox" data-drawer-close aria-hidden="true"></div>';
}

function kzca_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (kzca_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? kzca_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="kzca-underside-pillar" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function kzca_shell_social(): string
{
    $html = '';
    foreach (kzca_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="kzca-underside-community">' . $html . '</p>' : '';
}

function kzca_shell_foot_bottom(): string
{
    return '<div class="kzca-underside-bottom"><p class="kzca-underside-wording">© ' . esc_html(kzca_today('Y') . ' ' . kzca_brand() . '. ' . kzca_design('footer_note')) . '</p>'
        . '<nav class="kzca-underside-rules" aria-label="Chính sách">' . kzca_menu_links('legal') . '</nav>'
        . '<a class="kzca-underside-climb" href="#main" aria-label="Lên đầu trang">' . kzca_icon('up') . '</a></div>';
}

function kzca_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = kzca_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(kzca_url($key)) . '" class="' . trim(($key === 'stream' ? 'kzca-be-live' : '') . ($on ? ' kzca-be-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . kzca_icon(KZCA_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="kzca-thumbbar" aria-label="Lối tắt">' . $html . '<button type="button" class="kzca-dropdown-switchbtn" aria-controls="kzca-lateral" aria-expanded="false">' . kzca_icon('menu') . '<span>Menu</span></button></nav>';
}
