<?php
defined('ABSPATH') || exit;

function bzcl_shell_bar(): string
{
    return '<div class="bzcl-ledge"><div class="bzcl-ledge-inset"><span class="bzcl-ledge-thisday">' . esc_html(bzcl_date_label(bzcl_today())) . ' · GMT+7</span><nav class="bzcl-ledge-pointers" aria-label="Liên kết nhanh">' . bzcl_menu_links('top') . '</nav></div></div>';
}

function bzcl_shell_leagues(): string
{
    $here = (int) (bzcl_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (bzcl_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(bzcl_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . bzcl_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="bzcl-cups" aria-label="Giải đấu hàng đầu"><div class="bzcl-cups-inset">' . $html . '</div></nav>';
}

function bzcl_shell_toggle(): string
{
    return '<button class="bzcl-minibtn bzcl-commands-turnbtn" type="button" aria-controls="bzcl-sidestrip" aria-expanded="false" aria-label="Mở menu">' . bzcl_icon('menu') . '</button>';
}

function bzcl_shell_find(): string
{
    return '<form class="bzcl-search" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . bzcl_icon('search')
        . '<label class="screen-reader-text" for="bzcl-q">Tìm kiếm</label>'
        . '<input id="bzcl-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="bzcl-propose" aria-expanded="false" data-suggest>'
        . '<div class="bzcl-propose" id="bzcl-propose" role="region" aria-live="polite" hidden></div></form>';
}

function bzcl_shell_tools(): string
{
    $html = '<button class="bzcl-minibtn bzcl-summit-setup" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bzcl_icon('moon') . bzcl_icon('sun') . '</button>';
    return '<div class="bzcl-summit-toolkit">' . $html . bzcl_member_button() . '</div>';
}

function bzcl_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' bzcl-be-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (bzcl_menu('main') as $item) {
        $main .= $link($item, 'bzcl-sidestrip-anchor') . bzcl_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (bzcl_menu_view($item['url']) === 'stream' ? '<i class="bzcl-bullet" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'bzcl-sidestrip-anchor bzcl-sidestrip-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (bzcl_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (bzcl_featured() as $id => $l) {
        $cups .= '<a class="bzcl-sidestrip-cup' . ($here === $id ? ' bzcl-be-current' : '') . '" href="' . esc_url(bzcl_league_url($l)) . '"><span class="bzcl-sidestrip-insignia">' . bzcl_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = bzcl_menu_links('top');
    return '<aside class="bzcl-sidestrip" id="bzcl-sidestrip" aria-label="Điều hướng"><div class="bzcl-sidestrip-caption">' . bzcl_logo('bzcl-sidestrip-crestmark')
        . '<button class="bzcl-minibtn bzcl-sidestrip-shut" type="button" data-drawer-close aria-label="Đóng menu">' . bzcl_icon('close') . '</button></div>'
        . '<div class="bzcl-sidestrip-swipe"><nav class="bzcl-sidestrip-compass" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="bzcl-sidestrip-area" aria-labelledby="bzcl-rail-cups"><h2 class="bzcl-sidestrip-tagtext" id="bzcl-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="bzcl-sidestrip-area bzcl-sidestrip-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="bzcl-sidestrip-ending"><button class="bzcl-lightbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bzcl_icon('moon') . bzcl_icon('sun')
        . '<span class="bzcl-lightbtn-dark">Giao diện tối</span><span class="bzcl-lightbtn-light">Giao diện sáng</span></button><span class="bzcl-sidestrip-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="bzcl-screenlayer" data-drawer-close aria-hidden="true"></div>';
}

function bzcl_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (bzcl_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? bzcl_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="bzcl-ending-lane" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function bzcl_shell_social(): string
{
    $html = '';
    foreach (bzcl_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="bzcl-ending-contacts">' . $html . '</p>' : '';
}

function bzcl_shell_foot_bottom(): string
{
    return '<div class="bzcl-ending-bottom"><p class="bzcl-ending-wording">© ' . esc_html(bzcl_today('Y') . ' ' . bzcl_brand() . '. ' . bzcl_design('footer_note')) . '</p>'
        . '<nav class="bzcl-ending-terms" aria-label="Chính sách">' . bzcl_menu_links('legal') . '</nav>'
        . '<a class="bzcl-ending-gain" href="#main" aria-label="Lên đầu trang">' . bzcl_icon('up') . '</a></div>';
}

function bzcl_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = bzcl_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(bzcl_url($key)) . '" class="' . trim(($key === 'stream' ? 'bzcl-be-live' : '') . ($on ? ' bzcl-be-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . bzcl_icon(BZCL_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="bzcl-thumbbar" aria-label="Lối tắt">' . $html . '<button type="button" class="bzcl-commands-turnbtn" aria-controls="bzcl-sidestrip" aria-expanded="false">' . bzcl_icon('menu') . '<span>Menu</span></button></nav>';
}
