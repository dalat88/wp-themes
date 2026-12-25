<?php
defined('ABSPATH') || exit;

function kzsa_shell_bar(): string
{
    return '<div class="kzsa-ledge"><div class="kzsa-ledge-inward"><span class="kzsa-ledge-daybox">' . esc_html(kzsa_date_label(kzsa_today())) . ' · GMT+7</span><nav class="kzsa-ledge-urls" aria-label="Liên kết nhanh">' . kzsa_menu_links('top') . '</nav></div></div>';
}

function kzsa_shell_leagues(): string
{
    $here = (int) (kzsa_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (kzsa_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(kzsa_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . kzsa_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="kzsa-cups" aria-label="Giải đấu hàng đầu"><div class="kzsa-cups-inward">' . $html . '</div></nav>';
}

function kzsa_shell_toggle(): string
{
    return '<button class="kzsa-tinybtn kzsa-commands-onoff" type="button" aria-controls="kzsa-gutter" aria-expanded="false" aria-label="Mở menu">' . kzsa_icon('menu') . '</button>';
}

function kzsa_shell_find(): string
{
    return '<form class="kzsa-discover" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . kzsa_icon('search')
        . '<label class="screen-reader-text" for="kzsa-q">Tìm kiếm</label>'
        . '<input id="kzsa-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="kzsa-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="kzsa-relatedbox" id="kzsa-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function kzsa_shell_tools(): string
{
    $html = '<button class="kzsa-tinybtn kzsa-summit-manner" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kzsa_icon('moon') . kzsa_icon('sun') . '</button>';
    return '<div class="kzsa-summit-toolkit">' . $html . kzsa_member_button() . '</div>';
}

function kzsa_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' kzsa-so-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (kzsa_menu('main') as $item) {
        $main .= $link($item, 'kzsa-gutter-jump') . kzsa_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (kzsa_menu_view($item['url']) === 'stream' ? '<i class="kzsa-point" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'kzsa-gutter-jump kzsa-gutter-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (kzsa_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (kzsa_featured() as $id => $l) {
        $cups .= '<a class="kzsa-gutter-cup' . ($here === $id ? ' kzsa-so-current' : '') . '" href="' . esc_url(kzsa_league_url($l)) . '"><span class="kzsa-gutter-teamlogo">' . kzsa_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = kzsa_menu_links('top');
    return '<aside class="kzsa-gutter" id="kzsa-gutter" aria-label="Điều hướng"><div class="kzsa-gutter-titlebar">' . kzsa_logo('kzsa-gutter-symbol')
        . '<button class="kzsa-tinybtn kzsa-gutter-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . kzsa_icon('close') . '</button></div>'
        . '<div class="kzsa-gutter-roll"><nav class="kzsa-gutter-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="kzsa-gutter-sector" aria-labelledby="kzsa-rail-cups"><h2 class="kzsa-gutter-caption" id="kzsa-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="kzsa-gutter-sector kzsa-gutter-facts" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="kzsa-gutter-closing"><button class="kzsa-lightbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kzsa_icon('moon') . kzsa_icon('sun')
        . '<span class="kzsa-lightbtn-dark">Giao diện tối</span><span class="kzsa-lightbtn-light">Giao diện sáng</span></button><span class="kzsa-gutter-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="kzsa-screenlayer" data-drawer-close aria-hidden="true"></div>';
}

function kzsa_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (kzsa_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? kzsa_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="kzsa-closing-colbox" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function kzsa_shell_social(): string
{
    $html = '';
    foreach (kzsa_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="kzsa-closing-sociallinks">' . $html . '</p>' : '';
}

function kzsa_shell_foot_bottom(): string
{
    return '<div class="kzsa-closing-bottom"><p class="kzsa-closing-passage">© ' . esc_html(kzsa_today('Y') . ' ' . kzsa_brand() . '. ' . kzsa_design('footer_note')) . '</p>'
        . '<nav class="kzsa-closing-lawbox" aria-label="Chính sách">' . kzsa_menu_links('legal') . '</nav>'
        . '<a class="kzsa-closing-rise" href="#main" aria-label="Lên đầu trang">' . kzsa_icon('up') . '</a></div>';
}

function kzsa_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = kzsa_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(kzsa_url($key)) . '" class="' . trim(($key === 'stream' ? 'kzsa-so-live' : '') . ($on ? ' kzsa-so-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . kzsa_icon(KZSA_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="kzsa-dockbar" aria-label="Lối tắt">' . $html . '<button type="button" class="kzsa-commands-onoff" aria-controls="kzsa-gutter" aria-expanded="false">' . kzsa_icon('menu') . '<span>Menu</span></button></nav>';
}
