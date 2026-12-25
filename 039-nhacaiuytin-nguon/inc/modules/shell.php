<?php
defined('ABSPATH') || exit;

function utng_shell_toggle(): string
{
    return '<button class="utng-signbtn utng-menulist-togglebox" type="button" aria-controls="utng-bench" aria-expanded="false" aria-label="Mở menu">' . utng_icon('menu') . '</button>';
}

function utng_shell_find(): string
{
    return '<form class="utng-searchbox" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . utng_icon('search')
        . '<label class="screen-reader-text" for="utng-q">Tìm kiếm</label>'
        . '<input id="utng-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="utng-propose" aria-expanded="false" data-suggest>'
        . '<div class="utng-propose" id="utng-propose" role="region" aria-live="polite" hidden></div></form>';
}

function utng_shell_tools(): string
{
    $html = '<button class="utng-signbtn utng-apex-style" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . utng_icon('moon') . utng_icon('sun') . '</button>';
    return '<div class="utng-apex-gear">' . $html . utng_member_button() . '</div>';
}

function utng_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' utng-st-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (utng_menu('main') as $item) {
        $main .= $link($item, 'utng-bench-hyperlink') . utng_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (utng_menu_view($item['url']) === 'stream' ? '<i class="utng-spot" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'utng-bench-hyperlink utng-bench-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (utng_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (utng_featured() as $id => $l) {
        $cups .= '<a class="utng-bench-cup' . ($here === $id ? ' utng-st-current' : '') . '" href="' . esc_url(utng_league_url($l)) . '"><span class="utng-bench-coat">' . utng_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = utng_menu_links('top');
    return '<aside class="utng-bench" id="utng-bench" aria-label="Điều hướng"><div class="utng-bench-topline">' . utng_logo('utng-bench-trademark')
        . '<button class="utng-signbtn utng-bench-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . utng_icon('close') . '</button></div>'
        . '<div class="utng-bench-glide"><nav class="utng-bench-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="utng-bench-partbox" aria-labelledby="utng-rail-cups"><h2 class="utng-bench-namebox" id="utng-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="utng-bench-partbox utng-bench-details" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="utng-bench-tailend"><button class="utng-skinbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . utng_icon('moon') . utng_icon('sun')
        . '<span class="utng-skinbtn-dark">Giao diện tối</span><span class="utng-skinbtn-light">Giao diện sáng</span></button><span class="utng-bench-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="utng-mask" data-drawer-close aria-hidden="true"></div>';
}

function utng_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (utng_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? utng_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="utng-tailend-pillar" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function utng_shell_social(): string
{
    $html = '';
    foreach (utng_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="utng-tailend-contacts">' . $html . '</p>' : '';
}

function utng_shell_foot_bottom(): string
{
    return '<div class="utng-tailend-bottom"><p class="utng-tailend-prose">© ' . esc_html(utng_today('Y') . ' ' . utng_brand() . '. ' . utng_design('footer_note')) . '</p>'
        . '<nav class="utng-tailend-lawful" aria-label="Chính sách">' . utng_menu_links('legal') . '</nav>'
        . '<a class="utng-tailend-gain" href="#main" aria-label="Lên đầu trang">' . utng_icon('up') . '</a></div>';
}

function utng_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = utng_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(utng_url($key)) . '" class="' . trim(($key === 'stream' ? 'utng-st-live' : '') . ($on ? ' utng-st-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . utng_icon(UTNG_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="utng-thumbbar" aria-label="Lối tắt">' . $html . '<button type="button" class="utng-menulist-togglebox" aria-controls="utng-bench" aria-expanded="false">' . utng_icon('menu') . '<span>Menu</span></button></nav>';
}
