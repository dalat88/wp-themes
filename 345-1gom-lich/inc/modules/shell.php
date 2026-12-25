<?php
defined('ABSPATH') || exit;

function goli_shell_toggle(): string
{
    return '<button class="goli-roundbtn goli-menubox-togglebox" type="button" aria-controls="goli-bench" aria-expanded="false" aria-label="Mở menu">' . goli_icon('menu') . '</button>';
}

function goli_shell_find(): string
{
    return '<form class="goli-search" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . goli_icon('search')
        . '<label class="screen-reader-text" for="goli-q">Tìm kiếm</label>'
        . '<input id="goli-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="goli-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="goli-relatedbox" id="goli-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function goli_shell_tools(): string
{
    $html = '<button class="goli-roundbtn goli-high-style" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . goli_icon('moon') . goli_icon('sun') . '</button>';
    return '<div class="goli-high-utilities">' . $html . goli_member_button() . '</div>';
}

function goli_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' goli-when-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (goli_menu('main') as $item) {
        $main .= $link($item, 'goli-bench-anchor') . goli_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (goli_menu_view($item['url']) === 'stream' ? '<i class="goli-pin" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'goli-bench-anchor goli-bench-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (goli_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (goli_featured() as $id => $l) {
        $cups .= '<a class="goli-bench-cup' . ($here === $id ? ' goli-when-current' : '') . '" href="' . esc_url(goli_league_url($l)) . '"><span class="goli-bench-clubmark">' . goli_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = goli_menu_links('top');
    return '<aside class="goli-bench" id="goli-bench" aria-label="Điều hướng"><div class="goli-bench-capline">' . goli_logo('goli-bench-logotype')
        . '<button class="goli-roundbtn goli-bench-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . goli_icon('close') . '</button></div>'
        . '<div class="goli-bench-glide"><nav class="goli-bench-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="goli-bench-partbox" aria-labelledby="goli-rail-cups"><h2 class="goli-bench-tagtext" id="goli-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="goli-bench-partbox goli-bench-summary" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="goli-bench-closing"><button class="goli-skinbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . goli_icon('moon') . goli_icon('sun')
        . '<span class="goli-skinbtn-dark">Giao diện tối</span><span class="goli-skinbtn-light">Giao diện sáng</span></button><span class="goli-bench-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="goli-shadebox" data-drawer-close aria-hidden="true"></div>';
}

function goli_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (goli_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? goli_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="goli-closing-pillar" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function goli_shell_social(): string
{
    $html = '';
    foreach (goli_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="goli-closing-contacts">' . $html . '</p>' : '';
}

function goli_shell_foot_bottom(): string
{
    return '<div class="goli-closing-bottom"><p class="goli-closing-prose">© ' . esc_html(goli_today('Y') . ' ' . goli_brand() . '. ' . goli_design('footer_note')) . '</p>'
        . '<nav class="goli-closing-lawful" aria-label="Chính sách">' . goli_menu_links('legal') . '</nav>'
        . '<a class="goli-closing-grow" href="#main" aria-label="Lên đầu trang">' . goli_icon('up') . '</a></div>';
}

function goli_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = goli_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(goli_url($key)) . '" class="' . trim(($key === 'stream' ? 'goli-when-live' : '') . ($on ? ' goli-when-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . goli_icon(GOLI_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="goli-dockbar" aria-label="Lối tắt">' . $html . '<button type="button" class="goli-menubox-togglebox" aria-controls="goli-bench" aria-expanded="false">' . goli_icon('menu') . '<span>Menu</span></button></nav>';
}
