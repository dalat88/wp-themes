<?php
defined('ABSPATH') || exit;

function nwg_shell_leagues(): string
{
    $here = (int) (nwg_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (nwg_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(nwg_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . nwg_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="nwg-cups" aria-label="Giải đấu hàng đầu"><div class="nwg-cups-inward">' . $html . '</div></nav>';
}

function nwg_shell_toggle(): string
{
    return '<button class="nwg-tinybtn nwg-menulist-onoff" type="button" aria-controls="nwg-siding" aria-expanded="false" aria-label="Mở menu">' . nwg_icon('menu') . '</button>';
}

function nwg_shell_find(): string
{
    return '<form class="nwg-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . nwg_icon('search')
        . '<label class="screen-reader-text" for="nwg-q">Tìm kiếm</label>'
        . '<input id="nwg-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="nwg-propose" aria-expanded="false" data-suggest>'
        . '<div class="nwg-propose" id="nwg-propose" role="region" aria-live="polite" hidden></div></form>';
}

function nwg_shell_tools(): string
{
    $html = '<button class="nwg-tinybtn nwg-apex-kind" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . nwg_icon('moon') . nwg_icon('sun') . '</button>';
    return '<div class="nwg-apex-gear">' . $html . nwg_member_button() . '</div>';
}

function nwg_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' nwg-be-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (nwg_menu('main') as $item) {
        $main .= $link($item, 'nwg-siding-path') . nwg_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (nwg_menu_view($item['url']) === 'stream' ? '<i class="nwg-blip" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'nwg-siding-path nwg-siding-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (nwg_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (nwg_featured() as $id => $l) {
        $cups .= '<a class="nwg-siding-cup' . ($here === $id ? ' nwg-be-current' : '') . '" href="' . esc_url(nwg_league_url($l)) . '"><span class="nwg-siding-clubmark">' . nwg_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = nwg_menu_links('top');
    return '<aside class="nwg-siding" id="nwg-siding" aria-label="Điều hướng"><div class="nwg-siding-upperbar">' . nwg_logo('nwg-siding-logotype')
        . '<button class="nwg-tinybtn nwg-siding-closing" type="button" data-drawer-close aria-label="Đóng menu">' . nwg_icon('close') . '</button></div>'
        . '<div class="nwg-siding-slider"><nav class="nwg-siding-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="nwg-siding-area" aria-labelledby="nwg-rail-cups"><h2 class="nwg-siding-namebox" id="nwg-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="nwg-siding-area nwg-siding-facts" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="nwg-siding-tailend"><button class="nwg-daynight" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . nwg_icon('moon') . nwg_icon('sun')
        . '<span class="nwg-daynight-dark">Giao diện tối</span><span class="nwg-daynight-light">Giao diện sáng</span></button><span class="nwg-siding-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="nwg-screenlayer" data-drawer-close aria-hidden="true"></div>';
}

function nwg_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (nwg_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? nwg_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="nwg-tailend-column" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function nwg_shell_social(): string
{
    $html = '';
    foreach (nwg_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="nwg-tailend-sharebar">' . $html . '</p>' : '';
}

function nwg_shell_foot_bottom(): string
{
    return '<div class="nwg-tailend-bottom"><p class="nwg-tailend-prose">© ' . esc_html(nwg_today('Y') . ' ' . nwg_brand() . '. ' . nwg_design('footer_note')) . '</p>'
        . '<nav class="nwg-tailend-notices" aria-label="Chính sách">' . nwg_menu_links('legal') . '</nav>'
        . '<a class="nwg-tailend-ascend" href="#main" aria-label="Lên đầu trang">' . nwg_icon('up') . '</a></div>';
}

function nwg_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = nwg_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(nwg_url($key)) . '" class="' . trim(($key === 'stream' ? 'nwg-be-live' : '') . ($on ? ' nwg-be-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . nwg_icon(NWG_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="nwg-bottomnav" aria-label="Lối tắt">' . $html . '<button type="button" class="nwg-menulist-onoff" aria-controls="nwg-siding" aria-expanded="false">' . nwg_icon('menu') . '<span>Menu</span></button></nav>';
}
