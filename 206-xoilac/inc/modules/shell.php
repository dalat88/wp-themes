<?php
defined('ABSPATH') || exit;

function xlc_shell_toggle(): string
{
    return '<button class="xlc-roundbtn xlc-menulist-onoff" type="button" aria-controls="xlc-bench" aria-expanded="false" aria-label="Mở menu">' . xlc_icon('menu') . '</button>';
}

function xlc_shell_find(): string
{
    return '<form class="xlc-search" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . xlc_icon('search')
        . '<label class="screen-reader-text" for="xlc-q">Tìm kiếm</label>'
        . '<input id="xlc-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="xlc-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="xlc-relatedbox" id="xlc-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function xlc_shell_tools(): string
{
    $html = '<button class="xlc-roundbtn xlc-upper-manner" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . xlc_icon('moon') . xlc_icon('sun') . '</button>';
    return '<div class="xlc-upper-toolbar">' . $html . xlc_member_button() . '</div>';
}

function xlc_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' xlc-so-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (xlc_menu('main') as $item) {
        $main .= $link($item, 'xlc-bench-hyperlink') . xlc_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (xlc_menu_view($item['url']) === 'stream' ? '<i class="xlc-speck" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'xlc-bench-hyperlink xlc-bench-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (xlc_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (xlc_featured() as $id => $l) {
        $cups .= '<a class="xlc-bench-cup' . ($here === $id ? ' xlc-so-current' : '') . '" href="' . esc_url(xlc_league_url($l)) . '"><span class="xlc-bench-coat">' . xlc_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = xlc_menu_links('top');
    return '<aside class="xlc-bench" id="xlc-bench" aria-label="Điều hướng"><div class="xlc-bench-caption">' . xlc_logo('xlc-bench-symbol')
        . '<button class="xlc-roundbtn xlc-bench-dismiss" type="button" data-drawer-close aria-label="Đóng menu">' . xlc_icon('close') . '</button></div>'
        . '<div class="xlc-bench-overflow"><nav class="xlc-bench-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="xlc-bench-sector" aria-labelledby="xlc-rail-cups"><h2 class="xlc-bench-tagtext" id="xlc-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="xlc-bench-sector xlc-bench-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="xlc-bench-sole"><button class="xlc-themebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . xlc_icon('moon') . xlc_icon('sun')
        . '<span class="xlc-themebtn-dark">Giao diện tối</span><span class="xlc-themebtn-light">Giao diện sáng</span></button><span class="xlc-bench-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="xlc-underlay" data-drawer-close aria-hidden="true"></div>';
}

function xlc_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (xlc_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? xlc_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="xlc-sole-column" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function xlc_shell_social(): string
{
    $html = '';
    foreach (xlc_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="xlc-sole-community">' . $html . '</p>' : '';
}

function xlc_shell_foot_bottom(): string
{
    return '<div class="xlc-sole-bottom"><p class="xlc-sole-prose">© ' . esc_html(xlc_today('Y') . ' ' . xlc_brand() . '. ' . xlc_design('footer_note')) . '</p>'
        . '<nav class="xlc-sole-rules" aria-label="Chính sách">' . xlc_menu_links('legal') . '</nav>'
        . '<a class="xlc-sole-grow" href="#main" aria-label="Lên đầu trang">' . xlc_icon('up') . '</a></div>';
}

function xlc_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = xlc_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(xlc_url($key)) . '" class="' . trim(($key === 'stream' ? 'xlc-so-live' : '') . ($on ? ' xlc-so-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . xlc_icon(XLC_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="xlc-mobilebar" aria-label="Lối tắt">' . $html . '<button type="button" class="xlc-menulist-onoff" aria-controls="xlc-bench" aria-expanded="false">' . xlc_icon('menu') . '<span>Menu</span></button></nav>';
}
