<?php
defined('ABSPATH') || exit;

function utlv_shell_toggle(): string
{
    return '<button class="utlv-glyphbtn utlv-choices-onoff" type="button" aria-controls="utlv-strip" aria-expanded="false" aria-label="Mở menu">' . utlv_icon('menu') . '</button>';
}

function utlv_shell_find(): string
{
    return '<form class="utlv-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . utlv_icon('search')
        . '<label class="screen-reader-text" for="utlv-q">Tìm kiếm</label>'
        . '<input id="utlv-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="utlv-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="utlv-relatedbox" id="utlv-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function utlv_shell_tools(): string
{
    $html = '<button class="utlv-glyphbtn utlv-summit-style" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . utlv_icon('moon') . utlv_icon('sun') . '</button>';
    return '<div class="utlv-summit-kit">' . $html . utlv_member_button() . '</div>';
}

function utlv_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' utlv-st-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (utlv_menu('main') as $item) {
        $main .= $link($item, 'utlv-strip-anchor') . utlv_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (utlv_menu_view($item['url']) === 'stream' ? '<i class="utlv-speck" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'utlv-strip-anchor utlv-strip-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (utlv_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (utlv_featured() as $id => $l) {
        $cups .= '<a class="utlv-strip-cup' . ($here === $id ? ' utlv-st-current' : '') . '" href="' . esc_url(utlv_league_url($l)) . '"><span class="utlv-strip-clubmark">' . utlv_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = utlv_menu_links('top');
    return '<aside class="utlv-strip" id="utlv-strip" aria-label="Điều hướng"><div class="utlv-strip-header">' . utlv_logo('utlv-strip-badge')
        . '<button class="utlv-glyphbtn utlv-strip-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . utlv_icon('close') . '</button></div>'
        . '<div class="utlv-strip-roll"><nav class="utlv-strip-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="utlv-strip-area" aria-labelledby="utlv-rail-cups"><h2 class="utlv-strip-tagtext" id="utlv-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="utlv-strip-area utlv-strip-infobox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="utlv-strip-tailend"><button class="utlv-themebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . utlv_icon('moon') . utlv_icon('sun')
        . '<span class="utlv-themebtn-dark">Giao diện tối</span><span class="utlv-themebtn-light">Giao diện sáng</span></button><span class="utlv-strip-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="utlv-mask" data-drawer-close aria-hidden="true"></div>';
}

function utlv_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (utlv_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? utlv_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="utlv-tailend-column" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function utlv_shell_social(): string
{
    $html = '';
    foreach (utlv_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="utlv-tailend-contacts">' . $html . '</p>' : '';
}

function utlv_shell_foot_bottom(): string
{
    return '<div class="utlv-tailend-bottom"><p class="utlv-tailend-prose">© ' . esc_html(utlv_today('Y') . ' ' . utlv_brand() . '. ' . utlv_design('footer_note')) . '</p>'
        . '<nav class="utlv-tailend-policy" aria-label="Chính sách">' . utlv_menu_links('legal') . '</nav>'
        . '<a class="utlv-tailend-grow" href="#main" aria-label="Lên đầu trang">' . utlv_icon('up') . '</a></div>';
}

function utlv_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = utlv_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(utlv_url($key)) . '" class="' . trim(($key === 'stream' ? 'utlv-st-live' : '') . ($on ? ' utlv-st-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . utlv_icon(UTLV_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="utlv-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="utlv-choices-onoff" aria-controls="utlv-strip" aria-expanded="false">' . utlv_icon('menu') . '<span>Menu</span></button></nav>';
}
