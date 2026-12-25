<?php
defined('ABSPATH') || exit;

function gl_shell_bar(): string
{
    return '<div class="gl-ledge"><div class="gl-ledge-within"><span class="gl-ledge-thisday">' . esc_html(gl_date_label(gl_today())) . ' · GMT+7</span><nav class="gl-ledge-shortcuts" aria-label="Liên kết nhanh">' . gl_menu_links('top') . '</nav></div></div>';
}

function gl_shell_toggle(): string
{
    return '<button class="gl-roundbtn gl-menubox-onoff" type="button" aria-controls="gl-siding" aria-expanded="false" aria-label="Mở menu">' . gl_icon('menu') . '</button>';
}

function gl_shell_find(): string
{
    return '<form class="gl-searchbox" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . gl_icon('search')
        . '<label class="screen-reader-text" for="gl-q">Tìm kiếm</label>'
        . '<input id="gl-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="gl-related" aria-expanded="false" data-suggest>'
        . '<div class="gl-related" id="gl-related" role="region" aria-live="polite" hidden></div></form>';
}

function gl_shell_tools(): string
{
    $html = '<button class="gl-roundbtn gl-summit-manner" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . gl_icon('moon') . gl_icon('sun') . '</button>';
    return '<div class="gl-summit-gear">' . $html . gl_member_button() . '</div>';
}

function gl_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' gl-can-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (gl_menu('main') as $item) {
        $main .= $link($item, 'gl-siding-url') . gl_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (gl_menu_view($item['url']) === 'stream' ? '<i class="gl-bullet" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'gl-siding-url gl-siding-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (gl_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (gl_featured() as $id => $l) {
        $cups .= '<a class="gl-siding-cup' . ($here === $id ? ' gl-can-current' : '') . '" href="' . esc_url(gl_league_url($l)) . '"><span class="gl-siding-teamlogo">' . gl_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = gl_menu_links('top');
    return '<aside class="gl-siding" id="gl-siding" aria-label="Điều hướng"><div class="gl-siding-frontline">' . gl_logo('gl-siding-badge')
        . '<button class="gl-roundbtn gl-siding-closing" type="button" data-drawer-close aria-label="Đóng menu">' . gl_icon('close') . '</button></div>'
        . '<div class="gl-siding-scroller"><nav class="gl-siding-pilot" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="gl-siding-section" aria-labelledby="gl-rail-cups"><h2 class="gl-siding-titlebit" id="gl-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="gl-siding-section gl-siding-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="gl-siding-bottomline"><button class="gl-lightbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . gl_icon('moon') . gl_icon('sun')
        . '<span class="gl-lightbtn-dark">Giao diện tối</span><span class="gl-lightbtn-light">Giao diện sáng</span></button><span class="gl-siding-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="gl-mask" data-drawer-close aria-hidden="true"></div>';
}

function gl_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (gl_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? gl_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="gl-bottomline-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function gl_shell_social(): string
{
    $html = '';
    foreach (gl_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="gl-bottomline-networks">' . $html . '</p>' : '';
}

function gl_shell_foot_bottom(): string
{
    return '<div class="gl-bottomline-bottom"><p class="gl-bottomline-passage">© ' . esc_html(gl_today('Y') . ' ' . gl_brand() . '. ' . gl_design('footer_note')) . '</p>'
        . '<nav class="gl-bottomline-terms" aria-label="Chính sách">' . gl_menu_links('legal') . '</nav>'
        . '<a class="gl-bottomline-climb" href="#main" aria-label="Lên đầu trang">' . gl_icon('up') . '</a></div>';
}

function gl_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = gl_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(gl_url($key)) . '" class="' . trim(($key === 'stream' ? 'gl-can-live' : '') . ($on ? ' gl-can-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . gl_icon(GL_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="gl-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="gl-menubox-onoff" aria-controls="gl-siding" aria-expanded="false">' . gl_icon('menu') . '<span>Menu</span></button></nav>';
}
