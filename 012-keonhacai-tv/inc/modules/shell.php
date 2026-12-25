<?php
defined('ABSPATH') || exit;

function knt_shell_toggle(): string
{
    return '<button class="knt-signbtn knt-menubox-onoff" type="button" aria-controls="knt-column" aria-expanded="false" aria-label="Mở menu">' . knt_icon('menu') . '</button>';
}

function knt_shell_find(): string
{
    return '<form class="knt-discover" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . knt_icon('search')
        . '<label class="screen-reader-text" for="knt-q">Tìm kiếm</label>'
        . '<input id="knt-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="knt-recommend" aria-expanded="false" data-suggest>'
        . '<div class="knt-recommend" id="knt-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function knt_shell_tools(): string
{
    $html = '<button class="knt-signbtn knt-apex-method" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knt_icon('moon') . knt_icon('sun') . '</button>';
    return '<div class="knt-apex-helpers">' . $html . knt_member_button() . '</div>';
}

function knt_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' knt-by-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (knt_menu('main') as $item) {
        $main .= $link($item, 'knt-column-url') . knt_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (knt_menu_view($item['url']) === 'stream' ? '<i class="knt-spot" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'knt-column-url knt-column-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (knt_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (knt_featured() as $id => $l) {
        $cups .= '<a class="knt-column-cup' . ($here === $id ? ' knt-by-current' : '') . '" href="' . esc_url(knt_league_url($l)) . '"><span class="knt-column-shield">' . knt_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = knt_menu_links('top');
    return '<aside class="knt-column" id="knt-column" aria-label="Điều hướng"><div class="knt-column-masthead">' . knt_logo('knt-column-trademark')
        . '<button class="knt-signbtn knt-column-exit" type="button" data-drawer-close aria-label="Đóng menu">' . knt_icon('close') . '</button></div>'
        . '<div class="knt-column-scroller"><nav class="knt-column-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="knt-column-chapter" aria-labelledby="knt-rail-cups"><h2 class="knt-column-legend" id="knt-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="knt-column-chapter knt-column-infobox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="knt-column-underside"><button class="knt-themebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knt_icon('moon') . knt_icon('sun')
        . '<span class="knt-themebtn-dark">Giao diện tối</span><span class="knt-themebtn-light">Giao diện sáng</span></button><span class="knt-column-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="knt-mask" data-drawer-close aria-hidden="true"></div>';
}

function knt_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (knt_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? knt_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="knt-underside-pillar" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function knt_shell_social(): string
{
    $html = '';
    foreach (knt_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="knt-underside-contacts">' . $html . '</p>' : '';
}

function knt_shell_foot_bottom(): string
{
    return '<div class="knt-underside-bottom"><p class="knt-underside-wording">© ' . esc_html(knt_today('Y') . ' ' . knt_brand() . '. ' . knt_design('footer_note')) . '</p>'
        . '<nav class="knt-underside-policy" aria-label="Chính sách">' . knt_menu_links('legal') . '</nav>'
        . '<a class="knt-underside-climb" href="#main" aria-label="Lên đầu trang">' . knt_icon('up') . '</a></div>';
}

function knt_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = knt_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(knt_url($key)) . '" class="' . trim(($key === 'stream' ? 'knt-by-live' : '') . ($on ? ' knt-by-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . knt_icon(KNT_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="knt-thumbbar" aria-label="Lối tắt">' . $html . '<button type="button" class="knt-menubox-onoff" aria-controls="knt-column" aria-expanded="false">' . knt_icon('menu') . '<span>Menu</span></button></nav>';
}
