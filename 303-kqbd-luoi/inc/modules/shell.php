<?php
defined('ABSPATH') || exit;

function kzlu_shell_bar(): string
{
    return '<div class="kzlu-ledge"><div class="kzlu-ledge-inset"><span class="kzlu-ledge-thisday">' . esc_html(kzlu_date_label(kzlu_today())) . ' · GMT+7</span><nav class="kzlu-ledge-pointers" aria-label="Liên kết nhanh">' . kzlu_menu_links('top') . '</nav></div></div>';
}

function kzlu_shell_leagues(): string
{
    $here = (int) (kzlu_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (kzlu_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(kzlu_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . kzlu_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="kzlu-cups" aria-label="Giải đấu hàng đầu"><div class="kzlu-cups-inset">' . $html . '</div></nav>';
}

function kzlu_shell_toggle(): string
{
    return '<button class="kzlu-minibtn kzlu-commands-swapbtn" type="button" aria-controls="kzlu-strip" aria-expanded="false" aria-label="Mở menu">' . kzlu_icon('menu') . '</button>';
}

function kzlu_shell_find(): string
{
    return '<form class="kzlu-searchbox" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . kzlu_icon('search')
        . '<label class="screen-reader-text" for="kzlu-q">Tìm kiếm</label>'
        . '<input id="kzlu-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="kzlu-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="kzlu-relatedbox" id="kzlu-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function kzlu_shell_tools(): string
{
    $html = '<button class="kzlu-minibtn kzlu-summit-style" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kzlu_icon('moon') . kzlu_icon('sun') . '</button>';
    return '<div class="kzlu-summit-toolbar">' . $html . kzlu_member_button() . '</div>';
}

function kzlu_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' kzlu-with-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (kzlu_menu('main') as $item) {
        $main .= $link($item, 'kzlu-strip-ref') . kzlu_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (kzlu_menu_view($item['url']) === 'stream' ? '<i class="kzlu-pin" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'kzlu-strip-ref kzlu-strip-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (kzlu_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (kzlu_featured() as $id => $l) {
        $cups .= '<a class="kzlu-strip-cup' . ($here === $id ? ' kzlu-with-current' : '') . '" href="' . esc_url(kzlu_league_url($l)) . '"><span class="kzlu-strip-badge">' . kzlu_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = kzlu_menu_links('top');
    return '<aside class="kzlu-strip" id="kzlu-strip" aria-label="Điều hướng"><div class="kzlu-strip-crown">' . kzlu_logo('kzlu-strip-trademark')
        . '<button class="kzlu-minibtn kzlu-strip-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . kzlu_icon('close') . '</button></div>'
        . '<div class="kzlu-strip-overflow"><nav class="kzlu-strip-pilot" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="kzlu-strip-section" aria-labelledby="kzlu-rail-cups"><h2 class="kzlu-strip-lettering" id="kzlu-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="kzlu-strip-section kzlu-strip-facts" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="kzlu-strip-base"><button class="kzlu-skinbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kzlu_icon('moon') . kzlu_icon('sun')
        . '<span class="kzlu-skinbtn-dark">Giao diện tối</span><span class="kzlu-skinbtn-light">Giao diện sáng</span></button><span class="kzlu-strip-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="kzlu-screenlayer" data-drawer-close aria-hidden="true"></div>';
}

function kzlu_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (kzlu_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? kzlu_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="kzlu-base-colbox" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function kzlu_shell_social(): string
{
    $html = '';
    foreach (kzlu_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="kzlu-base-networks">' . $html . '</p>' : '';
}

function kzlu_shell_foot_bottom(): string
{
    return '<div class="kzlu-base-bottom"><p class="kzlu-base-content">© ' . esc_html(kzlu_today('Y') . ' ' . kzlu_brand() . '. ' . kzlu_design('footer_note')) . '</p>'
        . '<nav class="kzlu-base-policy" aria-label="Chính sách">' . kzlu_menu_links('legal') . '</nav>'
        . '<a class="kzlu-base-climb" href="#main" aria-label="Lên đầu trang">' . kzlu_icon('up') . '</a></div>';
}

function kzlu_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = kzlu_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(kzlu_url($key)) . '" class="' . trim(($key === 'stream' ? 'kzlu-with-live' : '') . ($on ? ' kzlu-with-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . kzlu_icon(KZLU_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="kzlu-mobilebar" aria-label="Lối tắt">' . $html . '<button type="button" class="kzlu-commands-swapbtn" aria-controls="kzlu-strip" aria-expanded="false">' . kzlu_icon('menu') . '<span>Menu</span></button></nav>';
}
