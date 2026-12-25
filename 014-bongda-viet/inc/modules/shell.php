<?php
defined('ABSPATH') || exit;

function bdvn_shell_bar(): string
{
    return '<div class="bdvn-rod"><div class="bdvn-rod-inner"><span class="bdvn-rod-thisday">' . esc_html(bdvn_date_label(bdvn_today())) . ' · GMT+7</span><nav class="bdvn-rod-jumps" aria-label="Liên kết nhanh">' . bdvn_menu_links('top') . '</nav></div></div>';
}

function bdvn_shell_leagues(): string
{
    $here = (int) (bdvn_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (bdvn_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(bdvn_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . bdvn_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="bdvn-cups" aria-label="Giải đấu hàng đầu"><div class="bdvn-cups-inner">' . $html . '</div></nav>';
}

function bdvn_shell_toggle(): string
{
    return '<button class="bdvn-tinybtn bdvn-dropdown-turnbtn" type="button" aria-controls="bdvn-gutter" aria-expanded="false" aria-label="Mở menu">' . bdvn_icon('menu') . '</button>';
}

function bdvn_shell_find(): string
{
    return '<form class="bdvn-search" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . bdvn_icon('search')
        . '<label class="screen-reader-text" for="bdvn-q">Tìm kiếm</label>'
        . '<input id="bdvn-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="bdvn-related" aria-expanded="false" data-suggest>'
        . '<div class="bdvn-related" id="bdvn-related" role="region" aria-live="polite" hidden></div></form>';
}

function bdvn_shell_tools(): string
{
    $html = '<button class="bdvn-tinybtn bdvn-apex-kind" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bdvn_icon('moon') . bdvn_icon('sun') . '</button>';
    return '<div class="bdvn-apex-utilities">' . $html . bdvn_member_button() . '</div>';
}

function bdvn_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' bdvn-has-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (bdvn_menu('main') as $item) {
        $main .= $link($item, 'bdvn-gutter-anchor') . bdvn_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (bdvn_menu_view($item['url']) === 'stream' ? '<i class="bdvn-point" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'bdvn-gutter-anchor bdvn-gutter-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (bdvn_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (bdvn_featured() as $id => $l) {
        $cups .= '<a class="bdvn-gutter-cup' . ($here === $id ? ' bdvn-has-current' : '') . '" href="' . esc_url(bdvn_league_url($l)) . '"><span class="bdvn-gutter-shield">' . bdvn_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = bdvn_menu_links('top');
    return '<aside class="bdvn-gutter" id="bdvn-gutter" aria-label="Điều hướng"><div class="bdvn-gutter-capline">' . bdvn_logo('bdvn-gutter-logotype')
        . '<button class="bdvn-tinybtn bdvn-gutter-closing" type="button" data-drawer-close aria-label="Đóng menu">' . bdvn_icon('close') . '</button></div>'
        . '<div class="bdvn-gutter-slider"><nav class="bdvn-gutter-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="bdvn-gutter-sector" aria-labelledby="bdvn-rail-cups"><h2 class="bdvn-gutter-legend" id="bdvn-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="bdvn-gutter-sector bdvn-gutter-facts" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="bdvn-gutter-bottomline"><button class="bdvn-tonebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bdvn_icon('moon') . bdvn_icon('sun')
        . '<span class="bdvn-tonebtn-dark">Giao diện tối</span><span class="bdvn-tonebtn-light">Giao diện sáng</span></button><span class="bdvn-gutter-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="bdvn-dimlayer" data-drawer-close aria-hidden="true"></div>';
}

function bdvn_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (bdvn_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? bdvn_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="bdvn-bottomline-stackcol" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function bdvn_shell_social(): string
{
    $html = '';
    foreach (bdvn_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="bdvn-bottomline-community">' . $html . '</p>' : '';
}

function bdvn_shell_foot_bottom(): string
{
    return '<div class="bdvn-bottomline-bottom"><p class="bdvn-bottomline-prose">© ' . esc_html(bdvn_today('Y') . ' ' . bdvn_brand() . '. ' . bdvn_design('footer_note')) . '</p>'
        . '<nav class="bdvn-bottomline-notices" aria-label="Chính sách">' . bdvn_menu_links('legal') . '</nav>'
        . '<a class="bdvn-bottomline-rise" href="#main" aria-label="Lên đầu trang">' . bdvn_icon('up') . '</a></div>';
}

function bdvn_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = bdvn_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(bdvn_url($key)) . '" class="' . trim(($key === 'stream' ? 'bdvn-has-live' : '') . ($on ? ' bdvn-has-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . bdvn_icon(BDVN_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="bdvn-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="bdvn-dropdown-turnbtn" aria-controls="bdvn-gutter" aria-expanded="false">' . bdvn_icon('menu') . '<span>Menu</span></button></nav>';
}
