<?php
defined('ABSPATH') || exit;

function bdtn_shell_bar(): string
{
    return '<div class="bdtn-rod"><div class="bdtn-rod-inward"><span class="bdtn-rod-daycell">' . esc_html(bdtn_date_label(bdtn_today())) . ' · GMT+7</span><nav class="bdtn-rod-urls" aria-label="Liên kết nhanh">' . bdtn_menu_links('top') . '</nav></div></div>';
}

function bdtn_shell_leagues(): string
{
    $here = (int) (bdtn_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (bdtn_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(bdtn_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . bdtn_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="bdtn-cups" aria-label="Giải đấu hàng đầu"><div class="bdtn-cups-inward">' . $html . '</div></nav>';
}

function bdtn_shell_toggle(): string
{
    return '<button class="bdtn-glyphbtn bdtn-commands-turnbtn" type="button" aria-controls="bdtn-flank" aria-expanded="false" aria-label="Mở menu">' . bdtn_icon('menu') . '</button>';
}

function bdtn_shell_find(): string
{
    return '<form class="bdtn-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . bdtn_icon('search')
        . '<label class="screen-reader-text" for="bdtn-q">Tìm kiếm</label>'
        . '<input id="bdtn-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="bdtn-recommend" aria-expanded="false" data-suggest>'
        . '<div class="bdtn-recommend" id="bdtn-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function bdtn_shell_tools(): string
{
    $html = '<button class="bdtn-glyphbtn bdtn-high-kind" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bdtn_icon('moon') . bdtn_icon('sun') . '</button>';
    return '<div class="bdtn-high-utilities">' . $html . bdtn_member_button() . '</div>';
}

function bdtn_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' bdtn-can-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (bdtn_menu('main') as $item) {
        $main .= $link($item, 'bdtn-flank-path') . bdtn_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (bdtn_menu_view($item['url']) === 'stream' ? '<i class="bdtn-blip" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'bdtn-flank-path bdtn-flank-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (bdtn_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (bdtn_featured() as $id => $l) {
        $cups .= '<a class="bdtn-flank-cup' . ($here === $id ? ' bdtn-can-current' : '') . '" href="' . esc_url(bdtn_league_url($l)) . '"><span class="bdtn-flank-insignia">' . bdtn_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = bdtn_menu_links('top');
    return '<aside class="bdtn-flank" id="bdtn-flank" aria-label="Điều hướng"><div class="bdtn-flank-frontline">' . bdtn_logo('bdtn-flank-crestmark')
        . '<button class="bdtn-glyphbtn bdtn-flank-exit" type="button" data-drawer-close aria-label="Đóng menu">' . bdtn_icon('close') . '</button></div>'
        . '<div class="bdtn-flank-glide"><nav class="bdtn-flank-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="bdtn-flank-region" aria-labelledby="bdtn-rail-cups"><h2 class="bdtn-flank-tagtext" id="bdtn-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="bdtn-flank-region bdtn-flank-data" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="bdtn-flank-basement"><button class="bdtn-daynight" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bdtn_icon('moon') . bdtn_icon('sun')
        . '<span class="bdtn-daynight-dark">Giao diện tối</span><span class="bdtn-daynight-light">Giao diện sáng</span></button><span class="bdtn-flank-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="bdtn-shadebox" data-drawer-close aria-hidden="true"></div>';
}

function bdtn_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (bdtn_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? bdtn_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="bdtn-basement-colbox" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function bdtn_shell_social(): string
{
    $html = '';
    foreach (bdtn_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="bdtn-basement-sociallinks">' . $html . '</p>' : '';
}

function bdtn_shell_foot_bottom(): string
{
    return '<div class="bdtn-basement-bottom"><p class="bdtn-basement-prose">© ' . esc_html(bdtn_today('Y') . ' ' . bdtn_brand() . '. ' . bdtn_design('footer_note')) . '</p>'
        . '<nav class="bdtn-basement-notices" aria-label="Chính sách">' . bdtn_menu_links('legal') . '</nav>'
        . '<a class="bdtn-basement-rise" href="#main" aria-label="Lên đầu trang">' . bdtn_icon('up') . '</a></div>';
}

function bdtn_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = bdtn_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(bdtn_url($key)) . '" class="' . trim(($key === 'stream' ? 'bdtn-can-live' : '') . ($on ? ' bdtn-can-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . bdtn_icon(BDTN_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="bdtn-bottombar" aria-label="Lối tắt">' . $html . '<button type="button" class="bdtn-commands-turnbtn" aria-controls="bdtn-flank" aria-expanded="false">' . bdtn_icon('menu') . '<span>Menu</span></button></nav>';
}
