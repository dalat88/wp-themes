<?php
defined('ABSPATH') || exit;

function kzna_shell_bar(): string
{
    return '<div class="kzna-rod"><div class="kzna-rod-inbox"><span class="kzna-rod-dayitem">' . esc_html(kzna_date_label(kzna_today())) . ' · GMT+7</span><nav class="kzna-rod-anchors" aria-label="Liên kết nhanh">' . kzna_menu_links('top') . '</nav></div></div>';
}

function kzna_shell_leagues(): string
{
    $here = (int) (kzna_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (kzna_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(kzna_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . kzna_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="kzna-cups" aria-label="Giải đấu hàng đầu"><div class="kzna-cups-inbox">' . $html . '</div></nav>';
}

function kzna_shell_toggle(): string
{
    return '<button class="kzna-tinybtn kzna-commands-onoff" type="button" aria-controls="kzna-flank" aria-expanded="false" aria-label="Mở menu">' . kzna_icon('menu') . '</button>';
}

function kzna_shell_find(): string
{
    return '<form class="kzna-searchbox" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . kzna_icon('search')
        . '<label class="screen-reader-text" for="kzna-q">Tìm kiếm</label>'
        . '<input id="kzna-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="kzna-propose" aria-expanded="false" data-suggest>'
        . '<div class="kzna-propose" id="kzna-propose" role="region" aria-live="polite" hidden></div></form>';
}

function kzna_shell_tools(): string
{
    $html = '<button class="kzna-tinybtn kzna-high-style" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kzna_icon('moon') . kzna_icon('sun') . '</button>';
    return '<div class="kzna-high-gear">' . $html . kzna_member_button() . '</div>';
}

function kzna_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' kzna-st-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (kzna_menu('main') as $item) {
        $main .= $link($item, 'kzna-flank-anchor') . kzna_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (kzna_menu_view($item['url']) === 'stream' ? '<i class="kzna-point" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'kzna-flank-anchor kzna-flank-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (kzna_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (kzna_featured() as $id => $l) {
        $cups .= '<a class="kzna-flank-cup' . ($here === $id ? ' kzna-st-current' : '') . '" href="' . esc_url(kzna_league_url($l)) . '"><span class="kzna-flank-coat">' . kzna_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = kzna_menu_links('top');
    return '<aside class="kzna-flank" id="kzna-flank" aria-label="Điều hướng"><div class="kzna-flank-upperbar">' . kzna_logo('kzna-flank-logotype')
        . '<button class="kzna-tinybtn kzna-flank-closing" type="button" data-drawer-close aria-label="Đóng menu">' . kzna_icon('close') . '</button></div>'
        . '<div class="kzna-flank-roll"><nav class="kzna-flank-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="kzna-flank-partbox" aria-labelledby="kzna-rail-cups"><h2 class="kzna-flank-lettering" id="kzna-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="kzna-flank-partbox kzna-flank-facts" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="kzna-flank-bottomline"><button class="kzna-skinbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kzna_icon('moon') . kzna_icon('sun')
        . '<span class="kzna-skinbtn-dark">Giao diện tối</span><span class="kzna-skinbtn-light">Giao diện sáng</span></button><span class="kzna-flank-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="kzna-screenlayer" data-drawer-close aria-hidden="true"></div>';
}

function kzna_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (kzna_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? kzna_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="kzna-bottomline-colbox" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function kzna_shell_social(): string
{
    $html = '';
    foreach (kzna_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="kzna-bottomline-contacts">' . $html . '</p>' : '';
}

function kzna_shell_foot_bottom(): string
{
    return '<div class="kzna-bottomline-bottom"><p class="kzna-bottomline-prose">© ' . esc_html(kzna_today('Y') . ' ' . kzna_brand() . '. ' . kzna_design('footer_note')) . '</p>'
        . '<nav class="kzna-bottomline-rules" aria-label="Chính sách">' . kzna_menu_links('legal') . '</nav>'
        . '<a class="kzna-bottomline-ascend" href="#main" aria-label="Lên đầu trang">' . kzna_icon('up') . '</a></div>';
}

function kzna_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = kzna_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(kzna_url($key)) . '" class="' . trim(($key === 'stream' ? 'kzna-st-live' : '') . ($on ? ' kzna-st-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . kzna_icon(KZNA_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="kzna-dockbar" aria-label="Lối tắt">' . $html . '<button type="button" class="kzna-commands-onoff" aria-controls="kzna-flank" aria-expanded="false">' . kzna_icon('menu') . '<span>Menu</span></button></nav>';
}
