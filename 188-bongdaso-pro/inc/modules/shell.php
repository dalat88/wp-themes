<?php
defined('ABSPATH') || exit;

function bdp_shell_toggle(): string
{
    return '<button class="bdp-minibtn bdp-menulist-turnbtn" type="button" aria-controls="bdp-bench" aria-expanded="false" aria-label="Mở menu">' . bdp_icon('menu') . '</button>';
}

function bdp_shell_find(): string
{
    return '<form class="bdp-search" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . bdp_icon('search')
        . '<label class="screen-reader-text" for="bdp-q">Tìm kiếm</label>'
        . '<input id="bdp-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="bdp-recommend" aria-expanded="false" data-suggest>'
        . '<div class="bdp-recommend" id="bdp-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function bdp_shell_tools(): string
{
    $html = '<button class="bdp-minibtn bdp-high-modality" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bdp_icon('moon') . bdp_icon('sun') . '</button>';
    return '<div class="bdp-high-utilities">' . $html . bdp_member_button() . '</div>';
}

function bdp_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' bdp-by-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (bdp_menu('main') as $item) {
        $main .= $link($item, 'bdp-bench-anchor') . bdp_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (bdp_menu_view($item['url']) === 'stream' ? '<i class="bdp-pin" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'bdp-bench-anchor bdp-bench-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (bdp_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (bdp_featured() as $id => $l) {
        $cups .= '<a class="bdp-bench-cup' . ($here === $id ? ' bdp-by-current' : '') . '" href="' . esc_url(bdp_league_url($l)) . '"><span class="bdp-bench-badge">' . bdp_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = bdp_menu_links('top');
    return '<aside class="bdp-bench" id="bdp-bench" aria-label="Điều hướng"><div class="bdp-bench-topline">' . bdp_logo('bdp-bench-logotype')
        . '<button class="bdp-minibtn bdp-bench-exit" type="button" data-drawer-close aria-label="Đóng menu">' . bdp_icon('close') . '</button></div>'
        . '<div class="bdp-bench-overflow"><nav class="bdp-bench-compass" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="bdp-bench-partbox" aria-labelledby="bdp-rail-cups"><h2 class="bdp-bench-tagtext" id="bdp-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="bdp-bench-partbox bdp-bench-facts" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="bdp-bench-basement"><button class="bdp-tonebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bdp_icon('moon') . bdp_icon('sun')
        . '<span class="bdp-tonebtn-dark">Giao diện tối</span><span class="bdp-tonebtn-light">Giao diện sáng</span></button><span class="bdp-bench-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="bdp-shadebox" data-drawer-close aria-hidden="true"></div>';
}

function bdp_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (bdp_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? bdp_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="bdp-basement-lane" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function bdp_shell_social(): string
{
    $html = '';
    foreach (bdp_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="bdp-basement-sharebar">' . $html . '</p>' : '';
}

function bdp_shell_foot_bottom(): string
{
    return '<div class="bdp-basement-bottom"><p class="bdp-basement-content">© ' . esc_html(bdp_today('Y') . ' ' . bdp_brand() . '. ' . bdp_design('footer_note')) . '</p>'
        . '<nav class="bdp-basement-lawful" aria-label="Chính sách">' . bdp_menu_links('legal') . '</nav>'
        . '<a class="bdp-basement-gain" href="#main" aria-label="Lên đầu trang">' . bdp_icon('up') . '</a></div>';
}

function bdp_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = bdp_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(bdp_url($key)) . '" class="' . trim(($key === 'stream' ? 'bdp-by-live' : '') . ($on ? ' bdp-by-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . bdp_icon(BDP_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="bdp-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="bdp-menulist-turnbtn" aria-controls="bdp-bench" aria-expanded="false">' . bdp_icon('menu') . '<span>Menu</span></button></nav>';
}
