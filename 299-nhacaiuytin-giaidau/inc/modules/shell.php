<?php
defined('ABSPATH') || exit;

function utgd_shell_toggle(): string
{
    return '<button class="utgd-minibtn utgd-menulist-togglebox" type="button" aria-controls="utgd-sidecol" aria-expanded="false" aria-label="Mở menu">' . utgd_icon('menu') . '</button>';
}

function utgd_shell_find(): string
{
    return '<form class="utgd-search" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . utgd_icon('search')
        . '<label class="screen-reader-text" for="utgd-q">Tìm kiếm</label>'
        . '<input id="utgd-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="utgd-recommend" aria-expanded="false" data-suggest>'
        . '<div class="utgd-recommend" id="utgd-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function utgd_shell_tools(): string
{
    $html = '<button class="utgd-minibtn utgd-summit-method" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . utgd_icon('moon') . utgd_icon('sun') . '</button>';
    return '<div class="utgd-summit-toolbar">' . $html . utgd_member_button() . '</div>';
}

function utgd_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' utgd-sta-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (utgd_menu('main') as $item) {
        $main .= $link($item, 'utgd-sidecol-url') . utgd_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (utgd_menu_view($item['url']) === 'stream' ? '<i class="utgd-spot" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'utgd-sidecol-url utgd-sidecol-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (utgd_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (utgd_featured() as $id => $l) {
        $cups .= '<a class="utgd-sidecol-cup' . ($here === $id ? ' utgd-sta-current' : '') . '" href="' . esc_url(utgd_league_url($l)) . '"><span class="utgd-sidecol-coat">' . utgd_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = utgd_menu_links('top');
    return '<aside class="utgd-sidecol" id="utgd-sidecol" aria-label="Điều hướng"><div class="utgd-sidecol-capline">' . utgd_logo('utgd-sidecol-emblem')
        . '<button class="utgd-minibtn utgd-sidecol-exit" type="button" data-drawer-close aria-label="Đóng menu">' . utgd_icon('close') . '</button></div>'
        . '<div class="utgd-sidecol-scroller"><nav class="utgd-sidecol-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="utgd-sidecol-partbox" aria-labelledby="utgd-rail-cups"><h2 class="utgd-sidecol-namebox" id="utgd-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="utgd-sidecol-partbox utgd-sidecol-summary" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="utgd-sidecol-ending"><button class="utgd-lampbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . utgd_icon('moon') . utgd_icon('sun')
        . '<span class="utgd-lampbtn-dark">Giao diện tối</span><span class="utgd-lampbtn-light">Giao diện sáng</span></button><span class="utgd-sidecol-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="utgd-dimlayer" data-drawer-close aria-hidden="true"></div>';
}

function utgd_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (utgd_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? utgd_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="utgd-ending-pillar" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function utgd_shell_social(): string
{
    $html = '';
    foreach (utgd_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="utgd-ending-community">' . $html . '</p>' : '';
}

function utgd_shell_foot_bottom(): string
{
    return '<div class="utgd-ending-bottom"><p class="utgd-ending-writing">© ' . esc_html(utgd_today('Y') . ' ' . utgd_brand() . '. ' . utgd_design('footer_note')) . '</p>'
        . '<nav class="utgd-ending-rules" aria-label="Chính sách">' . utgd_menu_links('legal') . '</nav>'
        . '<a class="utgd-ending-ascend" href="#main" aria-label="Lên đầu trang">' . utgd_icon('up') . '</a></div>';
}

function utgd_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = utgd_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(utgd_url($key)) . '" class="' . trim(($key === 'stream' ? 'utgd-sta-live' : '') . ($on ? ' utgd-sta-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . utgd_icon(UTGD_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="utgd-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="utgd-menulist-togglebox" aria-controls="utgd-sidecol" aria-expanded="false">' . utgd_icon('menu') . '<span>Menu</span></button></nav>';
}
