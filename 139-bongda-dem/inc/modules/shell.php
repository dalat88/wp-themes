<?php
defined('ABSPATH') || exit;

function bzde_shell_bar(): string
{
    return '<div class="bzde-beam"><div class="bzde-beam-inset"><span class="bzde-beam-daycell">' . esc_html(bzde_date_label(bzde_today())) . ' · GMT+7</span><nav class="bzde-beam-jumps" aria-label="Liên kết nhanh">' . bzde_menu_links('top') . '</nav></div></div>';
}

function bzde_shell_leagues(): string
{
    $here = (int) (bzde_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (bzde_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(bzde_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . bzde_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="bzde-cups" aria-label="Giải đấu hàng đầu"><div class="bzde-cups-inset">' . $html . '</div></nav>';
}

function bzde_shell_toggle(): string
{
    return '<button class="bzde-minibtn bzde-menulist-swapbtn" type="button" aria-controls="bzde-strip" aria-expanded="false" aria-label="Mở menu">' . bzde_icon('menu') . '</button>';
}

function bzde_shell_find(): string
{
    return '<form class="bzde-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . bzde_icon('search')
        . '<label class="screen-reader-text" for="bzde-q">Tìm kiếm</label>'
        . '<input id="bzde-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="bzde-related" aria-expanded="false" data-suggest>'
        . '<div class="bzde-related" id="bzde-related" role="region" aria-live="polite" hidden></div></form>';
}

function bzde_shell_tools(): string
{
    $html = '<button class="bzde-minibtn bzde-high-kind" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bzde_icon('moon') . bzde_icon('sun') . '</button>';
    return '<div class="bzde-high-utilities">' . $html . bzde_member_button() . '</div>';
}

function bzde_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' bzde-so-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (bzde_menu('main') as $item) {
        $main .= $link($item, 'bzde-strip-url') . bzde_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (bzde_menu_view($item['url']) === 'stream' ? '<i class="bzde-pin" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'bzde-strip-url bzde-strip-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (bzde_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (bzde_featured() as $id => $l) {
        $cups .= '<a class="bzde-strip-cup' . ($here === $id ? ' bzde-so-current' : '') . '" href="' . esc_url(bzde_league_url($l)) . '"><span class="bzde-strip-clubmark">' . bzde_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = bzde_menu_links('top');
    return '<aside class="bzde-strip" id="bzde-strip" aria-label="Điều hướng"><div class="bzde-strip-frontline">' . bzde_logo('bzde-strip-crestmark')
        . '<button class="bzde-minibtn bzde-strip-closing" type="button" data-drawer-close aria-label="Đóng menu">' . bzde_icon('close') . '</button></div>'
        . '<div class="bzde-strip-slider"><nav class="bzde-strip-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="bzde-strip-sector" aria-labelledby="bzde-rail-cups"><h2 class="bzde-strip-lettering" id="bzde-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="bzde-strip-sector bzde-strip-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="bzde-strip-plinth"><button class="bzde-lightbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bzde_icon('moon') . bzde_icon('sun')
        . '<span class="bzde-lightbtn-dark">Giao diện tối</span><span class="bzde-lightbtn-light">Giao diện sáng</span></button><span class="bzde-strip-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="bzde-underlay" data-drawer-close aria-hidden="true"></div>';
}

function bzde_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (bzde_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? bzde_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="bzde-plinth-stackcol" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function bzde_shell_social(): string
{
    $html = '';
    foreach (bzde_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="bzde-plinth-community">' . $html . '</p>' : '';
}

function bzde_shell_foot_bottom(): string
{
    return '<div class="bzde-plinth-bottom"><p class="bzde-plinth-prose">© ' . esc_html(bzde_today('Y') . ' ' . bzde_brand() . '. ' . bzde_design('footer_note')) . '</p>'
        . '<nav class="bzde-plinth-lawbox" aria-label="Chính sách">' . bzde_menu_links('legal') . '</nav>'
        . '<a class="bzde-plinth-rise" href="#main" aria-label="Lên đầu trang">' . bzde_icon('up') . '</a></div>';
}

function bzde_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = bzde_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(bzde_url($key)) . '" class="' . trim(($key === 'stream' ? 'bzde-so-live' : '') . ($on ? ' bzde-so-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . bzde_icon(BZDE_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="bzde-bottombar" aria-label="Lối tắt">' . $html . '<button type="button" class="bzde-menulist-swapbtn" aria-controls="bzde-strip" aria-expanded="false">' . bzde_icon('menu') . '<span>Menu</span></button></nav>';
}
