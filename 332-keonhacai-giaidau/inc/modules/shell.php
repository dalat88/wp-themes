<?php
defined('ABSPATH') || exit;

function kngd_shell_toggle(): string
{
    return '<button class="kngd-minibtn kngd-navlist-flipbtn" type="button" aria-controls="kngd-column" aria-expanded="false" aria-label="Mở menu">' . kngd_icon('menu') . '</button>';
}

function kngd_shell_find(): string
{
    return '<form class="kngd-discover" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . kngd_icon('search')
        . '<label class="screen-reader-text" for="kngd-q">Tìm kiếm</label>'
        . '<input id="kngd-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="kngd-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="kngd-relatedbox" id="kngd-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function kngd_shell_tools(): string
{
    $html = '<button class="kngd-minibtn kngd-apex-method" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kngd_icon('moon') . kngd_icon('sun') . '</button>';
    return '<div class="kngd-apex-helpers">' . $html . kngd_member_button() . '</div>';
}

function kngd_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' kngd-so-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (kngd_menu('main') as $item) {
        $main .= $link($item, 'kngd-column-jump') . kngd_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (kngd_menu_view($item['url']) === 'stream' ? '<i class="kngd-bullet" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'kngd-column-jump kngd-column-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (kngd_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (kngd_featured() as $id => $l) {
        $cups .= '<a class="kngd-column-cup' . ($here === $id ? ' kngd-so-current' : '') . '" href="' . esc_url(kngd_league_url($l)) . '"><span class="kngd-column-coat">' . kngd_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = kngd_menu_links('top');
    return '<aside class="kngd-column" id="kngd-column" aria-label="Điều hướng"><div class="kngd-column-lintel">' . kngd_logo('kngd-column-symbol')
        . '<button class="kngd-minibtn kngd-column-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . kngd_icon('close') . '</button></div>'
        . '<div class="kngd-column-scroller"><nav class="kngd-column-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="kngd-column-sector" aria-labelledby="kngd-rail-cups"><h2 class="kngd-column-tagtext" id="kngd-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="kngd-column-sector kngd-column-summary" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="kngd-column-floor"><button class="kngd-tonebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kngd_icon('moon') . kngd_icon('sun')
        . '<span class="kngd-tonebtn-dark">Giao diện tối</span><span class="kngd-tonebtn-light">Giao diện sáng</span></button><span class="kngd-column-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="kngd-underlay" data-drawer-close aria-hidden="true"></div>';
}

function kngd_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (kngd_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? kngd_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="kngd-floor-stackcol" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function kngd_shell_social(): string
{
    $html = '';
    foreach (kngd_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="kngd-floor-sociallinks">' . $html . '</p>' : '';
}

function kngd_shell_foot_bottom(): string
{
    return '<div class="kngd-floor-bottom"><p class="kngd-floor-content">© ' . esc_html(kngd_today('Y') . ' ' . kngd_brand() . '. ' . kngd_design('footer_note')) . '</p>'
        . '<nav class="kngd-floor-notices" aria-label="Chính sách">' . kngd_menu_links('legal') . '</nav>'
        . '<a class="kngd-floor-rise" href="#main" aria-label="Lên đầu trang">' . kngd_icon('up') . '</a></div>';
}

function kngd_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = kngd_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(kngd_url($key)) . '" class="' . trim(($key === 'stream' ? 'kngd-so-live' : '') . ($on ? ' kngd-so-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . kngd_icon(KNGD_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="kngd-thumbbar" aria-label="Lối tắt">' . $html . '<button type="button" class="kngd-navlist-flipbtn" aria-controls="kngd-column" aria-expanded="false">' . kngd_icon('menu') . '<span>Menu</span></button></nav>';
}
