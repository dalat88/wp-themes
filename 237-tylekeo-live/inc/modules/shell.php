<?php
defined('ABSPATH') || exit;

function tll_shell_toggle(): string
{
    return '<button class="tll-glyphbtn tll-dropdown-togglebox" type="button" aria-controls="tll-bench" aria-expanded="false" aria-label="Mở menu">' . tll_icon('menu') . '</button>';
}

function tll_shell_find(): string
{
    return '<form class="tll-lookup" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . tll_icon('search')
        . '<label class="screen-reader-text" for="tll-q">Tìm kiếm</label>'
        . '<input id="tll-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="tll-recommend" aria-expanded="false" data-suggest>'
        . '<div class="tll-recommend" id="tll-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function tll_shell_tools(): string
{
    $html = '<button class="tll-glyphbtn tll-high-method" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . tll_icon('moon') . tll_icon('sun') . '</button>';
    return '<div class="tll-high-kit">' . $html . tll_member_button() . '</div>';
}

function tll_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' tll-as-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (tll_menu('main') as $item) {
        $main .= $link($item, 'tll-bench-anchor') . tll_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (tll_menu_view($item['url']) === 'stream' ? '<i class="tll-point" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'tll-bench-anchor tll-bench-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (tll_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (tll_featured() as $id => $l) {
        $cups .= '<a class="tll-bench-cup' . ($here === $id ? ' tll-as-current' : '') . '" href="' . esc_url(tll_league_url($l)) . '"><span class="tll-bench-badge">' . tll_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = tll_menu_links('top');
    return '<aside class="tll-bench" id="tll-bench" aria-label="Điều hướng"><div class="tll-bench-upperbar">' . tll_logo('tll-bench-trademark')
        . '<button class="tll-glyphbtn tll-bench-shut" type="button" data-drawer-close aria-label="Đóng menu">' . tll_icon('close') . '</button></div>'
        . '<div class="tll-bench-roll"><nav class="tll-bench-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="tll-bench-section" aria-labelledby="tll-rail-cups"><h2 class="tll-bench-legend" id="tll-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="tll-bench-section tll-bench-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="tll-bench-sole"><button class="tll-skinbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . tll_icon('moon') . tll_icon('sun')
        . '<span class="tll-skinbtn-dark">Giao diện tối</span><span class="tll-skinbtn-light">Giao diện sáng</span></button><span class="tll-bench-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="tll-dimlayer" data-drawer-close aria-hidden="true"></div>';
}

function tll_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (tll_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? tll_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="tll-sole-stackcol" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function tll_shell_social(): string
{
    $html = '';
    foreach (tll_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="tll-sole-share">' . $html . '</p>' : '';
}

function tll_shell_foot_bottom(): string
{
    return '<div class="tll-sole-bottom"><p class="tll-sole-wording">© ' . esc_html(tll_today('Y') . ' ' . tll_brand() . '. ' . tll_design('footer_note')) . '</p>'
        . '<nav class="tll-sole-notices" aria-label="Chính sách">' . tll_menu_links('legal') . '</nav>'
        . '<a class="tll-sole-rise" href="#main" aria-label="Lên đầu trang">' . tll_icon('up') . '</a></div>';
}

function tll_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = tll_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(tll_url($key)) . '" class="' . trim(($key === 'stream' ? 'tll-as-live' : '') . ($on ? ' tll-as-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . tll_icon(TLL_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="tll-bottomnav" aria-label="Lối tắt">' . $html . '<button type="button" class="tll-dropdown-togglebox" aria-controls="tll-bench" aria-expanded="false">' . tll_icon('menu') . '<span>Menu</span></button></nav>';
}
