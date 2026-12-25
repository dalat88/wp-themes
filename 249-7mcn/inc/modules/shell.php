<?php
defined('ABSPATH') || exit;

function mcn_shell_toggle(): string
{
    return '<button class="mcn-tinybtn mcn-menubox-togglebox" type="button" aria-controls="mcn-bench" aria-expanded="false" aria-label="Mở menu">' . mcn_icon('menu') . '</button>';
}

function mcn_shell_find(): string
{
    return '<form class="mcn-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . mcn_icon('search')
        . '<label class="screen-reader-text" for="mcn-q">Tìm kiếm</label>'
        . '<input id="mcn-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="mcn-propose" aria-expanded="false" data-suggest>'
        . '<div class="mcn-propose" id="mcn-propose" role="region" aria-live="polite" hidden></div></form>';
}

function mcn_shell_tools(): string
{
    $html = '<button class="mcn-tinybtn mcn-high-kind" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . mcn_icon('moon') . mcn_icon('sun') . '</button>';
    return '<div class="mcn-high-toolbar">' . $html . mcn_member_button() . '</div>';
}

function mcn_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' mcn-by-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (mcn_menu('main') as $item) {
        $main .= $link($item, 'mcn-bench-jump') . mcn_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (mcn_menu_view($item['url']) === 'stream' ? '<i class="mcn-spot" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'mcn-bench-jump mcn-bench-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (mcn_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (mcn_featured() as $id => $l) {
        $cups .= '<a class="mcn-bench-cup' . ($here === $id ? ' mcn-by-current' : '') . '" href="' . esc_url(mcn_league_url($l)) . '"><span class="mcn-bench-clubmark">' . mcn_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = mcn_menu_links('top');
    return '<aside class="mcn-bench" id="mcn-bench" aria-label="Điều hướng"><div class="mcn-bench-capline">' . mcn_logo('mcn-bench-badge')
        . '<button class="mcn-tinybtn mcn-bench-shut" type="button" data-drawer-close aria-label="Đóng menu">' . mcn_icon('close') . '</button></div>'
        . '<div class="mcn-bench-roll"><nav class="mcn-bench-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="mcn-bench-area" aria-labelledby="mcn-rail-cups"><h2 class="mcn-bench-lettering" id="mcn-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="mcn-bench-area mcn-bench-summary" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="mcn-bench-underside"><button class="mcn-lightbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . mcn_icon('moon') . mcn_icon('sun')
        . '<span class="mcn-lightbtn-dark">Giao diện tối</span><span class="mcn-lightbtn-light">Giao diện sáng</span></button><span class="mcn-bench-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="mcn-mask" data-drawer-close aria-hidden="true"></div>';
}

function mcn_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (mcn_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? mcn_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="mcn-underside-stackcol" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function mcn_shell_social(): string
{
    $html = '';
    foreach (mcn_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="mcn-underside-community">' . $html . '</p>' : '';
}

function mcn_shell_foot_bottom(): string
{
    return '<div class="mcn-underside-bottom"><p class="mcn-underside-writing">© ' . esc_html(mcn_today('Y') . ' ' . mcn_brand() . '. ' . mcn_design('footer_note')) . '</p>'
        . '<nav class="mcn-underside-notices" aria-label="Chính sách">' . mcn_menu_links('legal') . '</nav>'
        . '<a class="mcn-underside-higher" href="#main" aria-label="Lên đầu trang">' . mcn_icon('up') . '</a></div>';
}

function mcn_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = mcn_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(mcn_url($key)) . '" class="' . trim(($key === 'stream' ? 'mcn-by-live' : '') . ($on ? ' mcn-by-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . mcn_icon(MCN_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="mcn-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="mcn-menubox-togglebox" aria-controls="mcn-bench" aria-expanded="false">' . mcn_icon('menu') . '<span>Menu</span></button></nav>';
}
