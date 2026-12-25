<?php
defined('ABSPATH') || exit;

function bzba_shell_bar(): string
{
    return '<div class="bzba-ledge"><div class="bzba-ledge-within"><span class="bzba-ledge-daybox">' . esc_html(bzba_date_label(bzba_today())) . ' · GMT+7</span><nav class="bzba-ledge-refs" aria-label="Liên kết nhanh">' . bzba_menu_links('top') . '</nav></div></div>';
}

function bzba_shell_leagues(): string
{
    $here = (int) (bzba_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (bzba_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(bzba_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . bzba_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="bzba-cups" aria-label="Giải đấu hàng đầu"><div class="bzba-cups-within">' . $html . '</div></nav>';
}

function bzba_shell_toggle(): string
{
    return '<button class="bzba-tinybtn bzba-commands-togglebox" type="button" aria-controls="bzba-siding" aria-expanded="false" aria-label="Mở menu">' . bzba_icon('menu') . '</button>';
}

function bzba_shell_find(): string
{
    return '<form class="bzba-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . bzba_icon('search')
        . '<label class="screen-reader-text" for="bzba-q">Tìm kiếm</label>'
        . '<input id="bzba-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="bzba-recommend" aria-expanded="false" data-suggest>'
        . '<div class="bzba-recommend" id="bzba-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function bzba_shell_tools(): string
{
    $html = '<button class="bzba-tinybtn bzba-upper-modality" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bzba_icon('moon') . bzba_icon('sun') . '</button>';
    return '<div class="bzba-upper-kit">' . $html . bzba_member_button() . '</div>';
}

function bzba_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' bzba-so-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (bzba_menu('main') as $item) {
        $main .= $link($item, 'bzba-siding-hyperlink') . bzba_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (bzba_menu_view($item['url']) === 'stream' ? '<i class="bzba-bullet" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'bzba-siding-hyperlink bzba-siding-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (bzba_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (bzba_featured() as $id => $l) {
        $cups .= '<a class="bzba-siding-cup' . ($here === $id ? ' bzba-so-current' : '') . '" href="' . esc_url(bzba_league_url($l)) . '"><span class="bzba-siding-badge">' . bzba_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = bzba_menu_links('top');
    return '<aside class="bzba-siding" id="bzba-siding" aria-label="Điều hướng"><div class="bzba-siding-toprow">' . bzba_logo('bzba-siding-crestmark')
        . '<button class="bzba-tinybtn bzba-siding-closing" type="button" data-drawer-close aria-label="Đóng menu">' . bzba_icon('close') . '</button></div>'
        . '<div class="bzba-siding-slider"><nav class="bzba-siding-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="bzba-siding-chapter" aria-labelledby="bzba-rail-cups"><h2 class="bzba-siding-titlebit" id="bzba-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="bzba-siding-chapter bzba-siding-data" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="bzba-siding-bottomline"><button class="bzba-lightbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bzba_icon('moon') . bzba_icon('sun')
        . '<span class="bzba-lightbtn-dark">Giao diện tối</span><span class="bzba-lightbtn-light">Giao diện sáng</span></button><span class="bzba-siding-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="bzba-underlay" data-drawer-close aria-hidden="true"></div>';
}

function bzba_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (bzba_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? bzba_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="bzba-bottomline-stackcol" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function bzba_shell_social(): string
{
    $html = '';
    foreach (bzba_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="bzba-bottomline-community">' . $html . '</p>' : '';
}

function bzba_shell_foot_bottom(): string
{
    return '<div class="bzba-bottomline-bottom"><p class="bzba-bottomline-wording">© ' . esc_html(bzba_today('Y') . ' ' . bzba_brand() . '. ' . bzba_design('footer_note')) . '</p>'
        . '<nav class="bzba-bottomline-lawful" aria-label="Chính sách">' . bzba_menu_links('legal') . '</nav>'
        . '<a class="bzba-bottomline-ascend" href="#main" aria-label="Lên đầu trang">' . bzba_icon('up') . '</a></div>';
}

function bzba_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = bzba_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(bzba_url($key)) . '" class="' . trim(($key === 'stream' ? 'bzba-so-live' : '') . ($on ? ' bzba-so-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . bzba_icon(BZBA_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="bzba-thumbbar" aria-label="Lối tắt">' . $html . '<button type="button" class="bzba-commands-togglebox" aria-controls="bzba-siding" aria-expanded="false">' . bzba_icon('menu') . '<span>Menu</span></button></nav>';
}
