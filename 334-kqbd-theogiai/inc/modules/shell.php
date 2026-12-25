<?php
defined('ABSPATH') || exit;

function kztg_shell_bar(): string
{
    return '<div class="kztg-rod"><div class="kztg-rod-inset"><span class="kztg-rod-dayone">' . esc_html(kztg_date_label(kztg_today())) . ' · GMT+7</span><nav class="kztg-rod-shortcuts" aria-label="Liên kết nhanh">' . kztg_menu_links('top') . '</nav></div></div>';
}

function kztg_shell_leagues(): string
{
    $here = (int) (kztg_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (kztg_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(kztg_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . kztg_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="kztg-cups" aria-label="Giải đấu hàng đầu"><div class="kztg-cups-inset">' . $html . '</div></nav>';
}

function kztg_shell_toggle(): string
{
    return '<button class="kztg-signbtn kztg-commands-turnbtn" type="button" aria-controls="kztg-column" aria-expanded="false" aria-label="Mở menu">' . kztg_icon('menu') . '</button>';
}

function kztg_shell_find(): string
{
    return '<form class="kztg-discover" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . kztg_icon('search')
        . '<label class="screen-reader-text" for="kztg-q">Tìm kiếm</label>'
        . '<input id="kztg-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="kztg-related" aria-expanded="false" data-suggest>'
        . '<div class="kztg-related" id="kztg-related" role="region" aria-live="polite" hidden></div></form>';
}

function kztg_shell_tools(): string
{
    $html = '<button class="kztg-signbtn kztg-summit-method" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kztg_icon('moon') . kztg_icon('sun') . '</button>';
    return '<div class="kztg-summit-helpers">' . $html . kztg_member_button() . '</div>';
}

function kztg_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' kztg-as-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (kztg_menu('main') as $item) {
        $main .= $link($item, 'kztg-column-url') . kztg_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (kztg_menu_view($item['url']) === 'stream' ? '<i class="kztg-speck" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'kztg-column-url kztg-column-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (kztg_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (kztg_featured() as $id => $l) {
        $cups .= '<a class="kztg-column-cup' . ($here === $id ? ' kztg-as-current' : '') . '" href="' . esc_url(kztg_league_url($l)) . '"><span class="kztg-column-coat">' . kztg_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = kztg_menu_links('top');
    return '<aside class="kztg-column" id="kztg-column" aria-label="Điều hướng"><div class="kztg-column-upperbar">' . kztg_logo('kztg-column-logotype')
        . '<button class="kztg-signbtn kztg-column-closing" type="button" data-drawer-close aria-label="Đóng menu">' . kztg_icon('close') . '</button></div>'
        . '<div class="kztg-column-roll"><nav class="kztg-column-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="kztg-column-region" aria-labelledby="kztg-rail-cups"><h2 class="kztg-column-lettering" id="kztg-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="kztg-column-region kztg-column-data" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="kztg-column-bottomline"><button class="kztg-daynight" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kztg_icon('moon') . kztg_icon('sun')
        . '<span class="kztg-daynight-dark">Giao diện tối</span><span class="kztg-daynight-light">Giao diện sáng</span></button><span class="kztg-column-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="kztg-mask" data-drawer-close aria-hidden="true"></div>';
}

function kztg_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (kztg_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? kztg_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="kztg-bottomline-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function kztg_shell_social(): string
{
    $html = '';
    foreach (kztg_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="kztg-bottomline-community">' . $html . '</p>' : '';
}

function kztg_shell_foot_bottom(): string
{
    return '<div class="kztg-bottomline-bottom"><p class="kztg-bottomline-wording">© ' . esc_html(kztg_today('Y') . ' ' . kztg_brand() . '. ' . kztg_design('footer_note')) . '</p>'
        . '<nav class="kztg-bottomline-rules" aria-label="Chính sách">' . kztg_menu_links('legal') . '</nav>'
        . '<a class="kztg-bottomline-ascend" href="#main" aria-label="Lên đầu trang">' . kztg_icon('up') . '</a></div>';
}

function kztg_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = kztg_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(kztg_url($key)) . '" class="' . trim(($key === 'stream' ? 'kztg-as-live' : '') . ($on ? ' kztg-as-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . kztg_icon(KZTG_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="kztg-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="kztg-commands-turnbtn" aria-controls="kztg-column" aria-expanded="false">' . kztg_icon('menu') . '<span>Menu</span></button></nav>';
}
