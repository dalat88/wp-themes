<?php
defined('ABSPATH') || exit;

function kqb_shell_toggle(): string
{
    return '<button class="kqb-signbtn kqb-menubox-swapbtn" type="button" aria-controls="kqb-balcony" aria-expanded="false" aria-label="Mở menu">' . kqb_icon('menu') . '</button>';
}

function kqb_shell_find(): string
{
    return '<form class="kqb-lookup" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . kqb_icon('search')
        . '<label class="screen-reader-text" for="kqb-q">Tìm kiếm</label>'
        . '<input id="kqb-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="kqb-propose" aria-expanded="false" data-suggest>'
        . '<div class="kqb-propose" id="kqb-propose" role="region" aria-live="polite" hidden></div></form>';
}

function kqb_shell_tools(): string
{
    $html = '<button class="kqb-signbtn kqb-high-method" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kqb_icon('moon') . kqb_icon('sun') . '</button>';
    return '<div class="kqb-high-helpers">' . $html . kqb_member_button() . '</div>';
}

function kqb_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' kqb-sta-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (kqb_menu('main') as $item) {
        $main .= $link($item, 'kqb-balcony-anchor') . kqb_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (kqb_menu_view($item['url']) === 'stream' ? '<i class="kqb-pin" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'kqb-balcony-anchor kqb-balcony-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (kqb_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (kqb_featured() as $id => $l) {
        $cups .= '<a class="kqb-balcony-cup' . ($here === $id ? ' kqb-sta-current' : '') . '" href="' . esc_url(kqb_league_url($l)) . '"><span class="kqb-balcony-insignia">' . kqb_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = kqb_menu_links('top');
    return '<aside class="kqb-balcony" id="kqb-balcony" aria-label="Điều hướng"><div class="kqb-balcony-masthead">' . kqb_logo('kqb-balcony-symbol')
        . '<button class="kqb-signbtn kqb-balcony-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . kqb_icon('close') . '</button></div>'
        . '<div class="kqb-balcony-glide"><nav class="kqb-balcony-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="kqb-balcony-region" aria-labelledby="kqb-rail-cups"><h2 class="kqb-balcony-tagtext" id="kqb-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="kqb-balcony-region kqb-balcony-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="kqb-balcony-closing"><button class="kqb-lightbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kqb_icon('moon') . kqb_icon('sun')
        . '<span class="kqb-lightbtn-dark">Giao diện tối</span><span class="kqb-lightbtn-light">Giao diện sáng</span></button><span class="kqb-balcony-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="kqb-screenlayer" data-drawer-close aria-hidden="true"></div>';
}

function kqb_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (kqb_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? kqb_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="kqb-closing-column" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function kqb_shell_social(): string
{
    $html = '';
    foreach (kqb_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="kqb-closing-contacts">' . $html . '</p>' : '';
}

function kqb_shell_foot_bottom(): string
{
    return '<div class="kqb-closing-bottom"><p class="kqb-closing-wording">© ' . esc_html(kqb_today('Y') . ' ' . kqb_brand() . '. ' . kqb_design('footer_note')) . '</p>'
        . '<nav class="kqb-closing-policy" aria-label="Chính sách">' . kqb_menu_links('legal') . '</nav>'
        . '<a class="kqb-closing-ascend" href="#main" aria-label="Lên đầu trang">' . kqb_icon('up') . '</a></div>';
}

function kqb_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = kqb_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(kqb_url($key)) . '" class="' . trim(($key === 'stream' ? 'kqb-sta-live' : '') . ($on ? ' kqb-sta-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . kqb_icon(KQB_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="kqb-bottomnav" aria-label="Lối tắt">' . $html . '<button type="button" class="kqb-menubox-swapbtn" aria-controls="kqb-balcony" aria-expanded="false">' . kqb_icon('menu') . '<span>Menu</span></button></nav>';
}
