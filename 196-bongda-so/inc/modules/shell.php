<?php
defined('ABSPATH') || exit;

function bdso_shell_bar(): string
{
    return '<div class="bdso-beam"><div class="bdso-beam-inner"><span class="bdso-beam-dayitem">' . esc_html(bdso_date_label(bdso_today())) . ' · GMT+7</span><nav class="bdso-beam-jumps" aria-label="Liên kết nhanh">' . bdso_menu_links('top') . '</nav></div></div>';
}

function bdso_shell_leagues(): string
{
    $here = (int) (bdso_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (bdso_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(bdso_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . bdso_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="bdso-cups" aria-label="Giải đấu hàng đầu"><div class="bdso-cups-inner">' . $html . '</div></nav>';
}

function bdso_shell_toggle(): string
{
    return '<button class="bdso-iconbtn bdso-dropdown-switchbtn" type="button" aria-controls="bdso-gutter" aria-expanded="false" aria-label="Mở menu">' . bdso_icon('menu') . '</button>';
}

function bdso_shell_find(): string
{
    return '<form class="bdso-search" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . bdso_icon('search')
        . '<label class="screen-reader-text" for="bdso-q">Tìm kiếm</label>'
        . '<input id="bdso-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="bdso-propose" aria-expanded="false" data-suggest>'
        . '<div class="bdso-propose" id="bdso-propose" role="region" aria-live="polite" hidden></div></form>';
}

function bdso_shell_tools(): string
{
    $html = '<button class="bdso-iconbtn bdso-summit-modality" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bdso_icon('moon') . bdso_icon('sun') . '</button>';
    return '<div class="bdso-summit-gear">' . $html . bdso_member_button() . '</div>';
}

function bdso_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' bdso-by-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (bdso_menu('main') as $item) {
        $main .= $link($item, 'bdso-gutter-url') . bdso_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (bdso_menu_view($item['url']) === 'stream' ? '<i class="bdso-pin" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'bdso-gutter-url bdso-gutter-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (bdso_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (bdso_featured() as $id => $l) {
        $cups .= '<a class="bdso-gutter-cup' . ($here === $id ? ' bdso-by-current' : '') . '" href="' . esc_url(bdso_league_url($l)) . '"><span class="bdso-gutter-clubmark">' . bdso_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = bdso_menu_links('top');
    return '<aside class="bdso-gutter" id="bdso-gutter" aria-label="Điều hướng"><div class="bdso-gutter-frontline">' . bdso_logo('bdso-gutter-logotype')
        . '<button class="bdso-iconbtn bdso-gutter-dismiss" type="button" data-drawer-close aria-label="Đóng menu">' . bdso_icon('close') . '</button></div>'
        . '<div class="bdso-gutter-overflow"><nav class="bdso-gutter-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="bdso-gutter-chapter" aria-labelledby="bdso-rail-cups"><h2 class="bdso-gutter-titlebit" id="bdso-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="bdso-gutter-chapter bdso-gutter-infobox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="bdso-gutter-base"><button class="bdso-skinbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bdso_icon('moon') . bdso_icon('sun')
        . '<span class="bdso-skinbtn-dark">Giao diện tối</span><span class="bdso-skinbtn-light">Giao diện sáng</span></button><span class="bdso-gutter-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="bdso-screenlayer" data-drawer-close aria-hidden="true"></div>';
}

function bdso_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (bdso_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? bdso_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="bdso-base-stackcol" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function bdso_shell_social(): string
{
    $html = '';
    foreach (bdso_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="bdso-base-share">' . $html . '</p>' : '';
}

function bdso_shell_foot_bottom(): string
{
    return '<div class="bdso-base-bottom"><p class="bdso-base-passage">© ' . esc_html(bdso_today('Y') . ' ' . bdso_brand() . '. ' . bdso_design('footer_note')) . '</p>'
        . '<nav class="bdso-base-notices" aria-label="Chính sách">' . bdso_menu_links('legal') . '</nav>'
        . '<a class="bdso-base-gain" href="#main" aria-label="Lên đầu trang">' . bdso_icon('up') . '</a></div>';
}

function bdso_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = bdso_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(bdso_url($key)) . '" class="' . trim(($key === 'stream' ? 'bdso-by-live' : '') . ($on ? ' bdso-by-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . bdso_icon(BDSO_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="bdso-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="bdso-dropdown-switchbtn" aria-controls="bdso-gutter" aria-expanded="false">' . bdso_icon('menu') . '<span>Menu</span></button></nav>';
}
