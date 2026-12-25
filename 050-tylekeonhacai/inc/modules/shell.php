<?php
defined('ABSPATH') || exit;

function tln_shell_toggle(): string
{
    return '<button class="tln-minibtn tln-choices-togglebox" type="button" aria-controls="tln-bench" aria-expanded="false" aria-label="Mở menu">' . tln_icon('menu') . '</button>';
}

function tln_shell_find(): string
{
    return '<form class="tln-searchbox" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . tln_icon('search')
        . '<label class="screen-reader-text" for="tln-q">Tìm kiếm</label>'
        . '<input id="tln-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="tln-propose" aria-expanded="false" data-suggest>'
        . '<div class="tln-propose" id="tln-propose" role="region" aria-live="polite" hidden></div></form>';
}

function tln_shell_tools(): string
{
    $html = '<button class="tln-minibtn tln-high-style" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . tln_icon('moon') . tln_icon('sun') . '</button>';
    return '<div class="tln-high-toolkit">' . $html . tln_member_button() . '</div>';
}

function tln_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' tln-so-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (tln_menu('main') as $item) {
        $main .= $link($item, 'tln-bench-anchor') . tln_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (tln_menu_view($item['url']) === 'stream' ? '<i class="tln-speck" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'tln-bench-anchor tln-bench-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (tln_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (tln_featured() as $id => $l) {
        $cups .= '<a class="tln-bench-cup' . ($here === $id ? ' tln-so-current' : '') . '" href="' . esc_url(tln_league_url($l)) . '"><span class="tln-bench-shield">' . tln_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = tln_menu_links('top');
    return '<aside class="tln-bench" id="tln-bench" aria-label="Điều hướng"><div class="tln-bench-heading">' . tln_logo('tln-bench-logotype')
        . '<button class="tln-minibtn tln-bench-shut" type="button" data-drawer-close aria-label="Đóng menu">' . tln_icon('close') . '</button></div>'
        . '<div class="tln-bench-swipe"><nav class="tln-bench-compass" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="tln-bench-sector" aria-labelledby="tln-rail-cups"><h2 class="tln-bench-titlebit" id="tln-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="tln-bench-sector tln-bench-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="tln-bench-underside"><button class="tln-lampbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . tln_icon('moon') . tln_icon('sun')
        . '<span class="tln-lampbtn-dark">Giao diện tối</span><span class="tln-lampbtn-light">Giao diện sáng</span></button><span class="tln-bench-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="tln-underlay" data-drawer-close aria-hidden="true"></div>';
}

function tln_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (tln_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? tln_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="tln-underside-column" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function tln_shell_social(): string
{
    $html = '';
    foreach (tln_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="tln-underside-community">' . $html . '</p>' : '';
}

function tln_shell_foot_bottom(): string
{
    return '<div class="tln-underside-bottom"><p class="tln-underside-prose">© ' . esc_html(tln_today('Y') . ' ' . tln_brand() . '. ' . tln_design('footer_note')) . '</p>'
        . '<nav class="tln-underside-policy" aria-label="Chính sách">' . tln_menu_links('legal') . '</nav>'
        . '<a class="tln-underside-higher" href="#main" aria-label="Lên đầu trang">' . tln_icon('up') . '</a></div>';
}

function tln_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = tln_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(tln_url($key)) . '" class="' . trim(($key === 'stream' ? 'tln-so-live' : '') . ($on ? ' tln-so-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . tln_icon(TLN_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="tln-bottombar" aria-label="Lối tắt">' . $html . '<button type="button" class="tln-choices-togglebox" aria-controls="tln-bench" aria-expanded="false">' . tln_icon('menu') . '<span>Menu</span></button></nav>';
}
