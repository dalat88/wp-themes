<?php
defined('ABSPATH') || exit;

function knou_shell_toggle(): string
{
    return '<button class="knou-roundbtn knou-choices-flipbtn" type="button" aria-controls="knou-balcony" aria-expanded="false" aria-label="Mở menu">' . knou_icon('menu') . '</button>';
}

function knou_shell_find(): string
{
    return '<form class="knou-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . knou_icon('search')
        . '<label class="screen-reader-text" for="knou-q">Tìm kiếm</label>'
        . '<input id="knou-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="knou-propose" aria-expanded="false" data-suggest>'
        . '<div class="knou-propose" id="knou-propose" role="region" aria-live="polite" hidden></div></form>';
}

function knou_shell_tools(): string
{
    $html = '<button class="knou-roundbtn knou-summit-method" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knou_icon('moon') . knou_icon('sun') . '</button>';
    return '<div class="knou-summit-toolbar">' . $html . knou_member_button() . '</div>';
}

function knou_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' knou-at-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (knou_menu('main') as $item) {
        $main .= $link($item, 'knou-balcony-url') . knou_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (knou_menu_view($item['url']) === 'stream' ? '<i class="knou-pin" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'knou-balcony-url knou-balcony-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (knou_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (knou_featured() as $id => $l) {
        $cups .= '<a class="knou-balcony-cup' . ($here === $id ? ' knou-at-current' : '') . '" href="' . esc_url(knou_league_url($l)) . '"><span class="knou-balcony-teamlogo">' . knou_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = knou_menu_links('top');
    return '<aside class="knou-balcony" id="knou-balcony" aria-label="Điều hướng"><div class="knou-balcony-frontline">' . knou_logo('knou-balcony-logotype')
        . '<button class="knou-roundbtn knou-balcony-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . knou_icon('close') . '</button></div>'
        . '<div class="knou-balcony-overflow"><nav class="knou-balcony-pilot" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="knou-balcony-section" aria-labelledby="knou-rail-cups"><h2 class="knou-balcony-lettering" id="knou-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="knou-balcony-section knou-balcony-infobox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="knou-balcony-base"><button class="knou-daynight" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knou_icon('moon') . knou_icon('sun')
        . '<span class="knou-daynight-dark">Giao diện tối</span><span class="knou-daynight-light">Giao diện sáng</span></button><span class="knou-balcony-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="knou-mask" data-drawer-close aria-hidden="true"></div>';
}

function knou_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (knou_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? knou_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="knou-base-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function knou_shell_social(): string
{
    $html = '';
    foreach (knou_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="knou-base-sharebar">' . $html . '</p>' : '';
}

function knou_shell_foot_bottom(): string
{
    return '<div class="knou-base-bottom"><p class="knou-base-prose">© ' . esc_html(knou_today('Y') . ' ' . knou_brand() . '. ' . knou_design('footer_note')) . '</p>'
        . '<nav class="knou-base-rules" aria-label="Chính sách">' . knou_menu_links('legal') . '</nav>'
        . '<a class="knou-base-gain" href="#main" aria-label="Lên đầu trang">' . knou_icon('up') . '</a></div>';
}

function knou_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = knou_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(knou_url($key)) . '" class="' . trim(($key === 'stream' ? 'knou-at-live' : '') . ($on ? ' knou-at-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . knou_icon(KNOU_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="knou-bottombar" aria-label="Lối tắt">' . $html . '<button type="button" class="knou-choices-flipbtn" aria-controls="knou-balcony" aria-expanded="false">' . knou_icon('menu') . '<span>Menu</span></button></nav>';
}
