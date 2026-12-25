<?php
defined('ABSPATH') || exit;

function kbo_shell_toggle(): string
{
    return '<button class="kbo-roundbtn kbo-commands-switchbtn" type="button" aria-controls="kbo-flank" aria-expanded="false" aria-label="Mở menu">' . kbo_icon('menu') . '</button>';
}

function kbo_shell_find(): string
{
    return '<form class="kbo-search" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . kbo_icon('search')
        . '<label class="screen-reader-text" for="kbo-q">Tìm kiếm</label>'
        . '<input id="kbo-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="kbo-related" aria-expanded="false" data-suggest>'
        . '<div class="kbo-related" id="kbo-related" role="region" aria-live="polite" hidden></div></form>';
}

function kbo_shell_tools(): string
{
    $html = '<button class="kbo-roundbtn kbo-high-method" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kbo_icon('moon') . kbo_icon('sun') . '</button>';
    return '<div class="kbo-high-toolkit">' . $html . kbo_member_button() . '</div>';
}

function kbo_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' kbo-at-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (kbo_menu('main') as $item) {
        $main .= $link($item, 'kbo-flank-ref') . kbo_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (kbo_menu_view($item['url']) === 'stream' ? '<i class="kbo-spot" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'kbo-flank-ref kbo-flank-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (kbo_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (kbo_featured() as $id => $l) {
        $cups .= '<a class="kbo-flank-cup' . ($here === $id ? ' kbo-at-current' : '') . '" href="' . esc_url(kbo_league_url($l)) . '"><span class="kbo-flank-teamlogo">' . kbo_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = kbo_menu_links('top');
    return '<aside class="kbo-flank" id="kbo-flank" aria-label="Điều hướng"><div class="kbo-flank-masthead">' . kbo_logo('kbo-flank-crestmark')
        . '<button class="kbo-roundbtn kbo-flank-closing" type="button" data-drawer-close aria-label="Đóng menu">' . kbo_icon('close') . '</button></div>'
        . '<div class="kbo-flank-scroller"><nav class="kbo-flank-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="kbo-flank-chapter" aria-labelledby="kbo-rail-cups"><h2 class="kbo-flank-tagtext" id="kbo-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="kbo-flank-chapter kbo-flank-facts" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="kbo-flank-ending"><button class="kbo-tonebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kbo_icon('moon') . kbo_icon('sun')
        . '<span class="kbo-tonebtn-dark">Giao diện tối</span><span class="kbo-tonebtn-light">Giao diện sáng</span></button><span class="kbo-flank-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="kbo-dimlayer" data-drawer-close aria-hidden="true"></div>';
}

function kbo_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (kbo_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? kbo_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="kbo-ending-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function kbo_shell_social(): string
{
    $html = '';
    foreach (kbo_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="kbo-ending-share">' . $html . '</p>' : '';
}

function kbo_shell_foot_bottom(): string
{
    return '<div class="kbo-ending-bottom"><p class="kbo-ending-passage">© ' . esc_html(kbo_today('Y') . ' ' . kbo_brand() . '. ' . kbo_design('footer_note')) . '</p>'
        . '<nav class="kbo-ending-policy" aria-label="Chính sách">' . kbo_menu_links('legal') . '</nav>'
        . '<a class="kbo-ending-grow" href="#main" aria-label="Lên đầu trang">' . kbo_icon('up') . '</a></div>';
}

function kbo_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = kbo_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(kbo_url($key)) . '" class="' . trim(($key === 'stream' ? 'kbo-at-live' : '') . ($on ? ' kbo-at-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . kbo_icon(KBO_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="kbo-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="kbo-commands-switchbtn" aria-controls="kbo-flank" aria-expanded="false">' . kbo_icon('menu') . '<span>Menu</span></button></nav>';
}
