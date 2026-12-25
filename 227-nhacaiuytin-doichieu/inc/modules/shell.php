<?php
defined('ABSPATH') || exit;

function utdc_shell_toggle(): string
{
    return '<button class="utdc-iconbtn utdc-menulist-onoff" type="button" aria-controls="utdc-flank" aria-expanded="false" aria-label="Mở menu">' . utdc_icon('menu') . '</button>';
}

function utdc_shell_find(): string
{
    return '<form class="utdc-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . utdc_icon('search')
        . '<label class="screen-reader-text" for="utdc-q">Tìm kiếm</label>'
        . '<input id="utdc-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="utdc-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="utdc-relatedbox" id="utdc-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function utdc_shell_tools(): string
{
    $html = '<button class="utdc-iconbtn utdc-upper-manner" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . utdc_icon('moon') . utdc_icon('sun') . '</button>';
    return '<div class="utdc-upper-utilities">' . $html . utdc_member_button() . '</div>';
}

function utdc_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' utdc-with-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (utdc_menu('main') as $item) {
        $main .= $link($item, 'utdc-flank-path') . utdc_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (utdc_menu_view($item['url']) === 'stream' ? '<i class="utdc-bullet" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'utdc-flank-path utdc-flank-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (utdc_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (utdc_featured() as $id => $l) {
        $cups .= '<a class="utdc-flank-cup' . ($here === $id ? ' utdc-with-current' : '') . '" href="' . esc_url(utdc_league_url($l)) . '"><span class="utdc-flank-coat">' . utdc_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = utdc_menu_links('top');
    return '<aside class="utdc-flank" id="utdc-flank" aria-label="Điều hướng"><div class="utdc-flank-caption">' . utdc_logo('utdc-flank-symbol')
        . '<button class="utdc-iconbtn utdc-flank-exit" type="button" data-drawer-close aria-label="Đóng menu">' . utdc_icon('close') . '</button></div>'
        . '<div class="utdc-flank-slider"><nav class="utdc-flank-compass" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="utdc-flank-section" aria-labelledby="utdc-rail-cups"><h2 class="utdc-flank-tagtext" id="utdc-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="utdc-flank-section utdc-flank-infobox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="utdc-flank-base"><button class="utdc-themebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . utdc_icon('moon') . utdc_icon('sun')
        . '<span class="utdc-themebtn-dark">Giao diện tối</span><span class="utdc-themebtn-light">Giao diện sáng</span></button><span class="utdc-flank-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="utdc-underlay" data-drawer-close aria-hidden="true"></div>';
}

function utdc_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (utdc_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? utdc_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="utdc-base-colbox" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function utdc_shell_social(): string
{
    $html = '';
    foreach (utdc_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="utdc-base-community">' . $html . '</p>' : '';
}

function utdc_shell_foot_bottom(): string
{
    return '<div class="utdc-base-bottom"><p class="utdc-base-prose">© ' . esc_html(utdc_today('Y') . ' ' . utdc_brand() . '. ' . utdc_design('footer_note')) . '</p>'
        . '<nav class="utdc-base-notices" aria-label="Chính sách">' . utdc_menu_links('legal') . '</nav>'
        . '<a class="utdc-base-rise" href="#main" aria-label="Lên đầu trang">' . utdc_icon('up') . '</a></div>';
}

function utdc_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = utdc_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(utdc_url($key)) . '" class="' . trim(($key === 'stream' ? 'utdc-with-live' : '') . ($on ? ' utdc-with-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . utdc_icon(UTDC_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="utdc-bottomnav" aria-label="Lối tắt">' . $html . '<button type="button" class="utdc-menulist-onoff" aria-controls="utdc-flank" aria-expanded="false">' . utdc_icon('menu') . '<span>Menu</span></button></nav>';
}
