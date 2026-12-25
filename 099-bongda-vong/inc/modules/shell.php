<?php
defined('ABSPATH') || exit;

function bzvo_shell_bar(): string
{
    return '<div class="bzvo-rod"><div class="bzvo-rod-inward"><span class="bzvo-rod-dayitem">' . esc_html(bzvo_date_label(bzvo_today())) . ' · GMT+7</span><nav class="bzvo-rod-anchors" aria-label="Liên kết nhanh">' . bzvo_menu_links('top') . '</nav></div></div>';
}

function bzvo_shell_leagues(): string
{
    $here = (int) (bzvo_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (bzvo_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(bzvo_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . bzvo_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="bzvo-cups" aria-label="Giải đấu hàng đầu"><div class="bzvo-cups-inward">' . $html . '</div></nav>';
}

function bzvo_shell_toggle(): string
{
    return '<button class="bzvo-signbtn bzvo-navlist-togglebox" type="button" aria-controls="bzvo-margins" aria-expanded="false" aria-label="Mở menu">' . bzvo_icon('menu') . '</button>';
}

function bzvo_shell_find(): string
{
    return '<form class="bzvo-lookup" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . bzvo_icon('search')
        . '<label class="screen-reader-text" for="bzvo-q">Tìm kiếm</label>'
        . '<input id="bzvo-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="bzvo-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="bzvo-relatedbox" id="bzvo-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function bzvo_shell_tools(): string
{
    $html = '<button class="bzvo-signbtn bzvo-upper-method" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bzvo_icon('moon') . bzvo_icon('sun') . '</button>';
    return '<div class="bzvo-upper-utilities">' . $html . bzvo_member_button() . '</div>';
}

function bzvo_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' bzvo-at-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (bzvo_menu('main') as $item) {
        $main .= $link($item, 'bzvo-margins-ref') . bzvo_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (bzvo_menu_view($item['url']) === 'stream' ? '<i class="bzvo-point" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'bzvo-margins-ref bzvo-margins-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (bzvo_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (bzvo_featured() as $id => $l) {
        $cups .= '<a class="bzvo-margins-cup' . ($here === $id ? ' bzvo-at-current' : '') . '" href="' . esc_url(bzvo_league_url($l)) . '"><span class="bzvo-margins-clubmark">' . bzvo_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = bzvo_menu_links('top');
    return '<aside class="bzvo-margins" id="bzvo-margins" aria-label="Điều hướng"><div class="bzvo-margins-lintel">' . bzvo_logo('bzvo-margins-logotype')
        . '<button class="bzvo-signbtn bzvo-margins-exit" type="button" data-drawer-close aria-label="Đóng menu">' . bzvo_icon('close') . '</button></div>'
        . '<div class="bzvo-margins-scroller"><nav class="bzvo-margins-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="bzvo-margins-section" aria-labelledby="bzvo-rail-cups"><h2 class="bzvo-margins-tagtext" id="bzvo-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="bzvo-margins-section bzvo-margins-infobox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="bzvo-margins-ending"><button class="bzvo-skinbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bzvo_icon('moon') . bzvo_icon('sun')
        . '<span class="bzvo-skinbtn-dark">Giao diện tối</span><span class="bzvo-skinbtn-light">Giao diện sáng</span></button><span class="bzvo-margins-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="bzvo-mask" data-drawer-close aria-hidden="true"></div>';
}

function bzvo_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (bzvo_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? bzvo_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="bzvo-ending-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function bzvo_shell_social(): string
{
    $html = '';
    foreach (bzvo_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="bzvo-ending-sharebar">' . $html . '</p>' : '';
}

function bzvo_shell_foot_bottom(): string
{
    return '<div class="bzvo-ending-bottom"><p class="bzvo-ending-content">© ' . esc_html(bzvo_today('Y') . ' ' . bzvo_brand() . '. ' . bzvo_design('footer_note')) . '</p>'
        . '<nav class="bzvo-ending-notices" aria-label="Chính sách">' . bzvo_menu_links('legal') . '</nav>'
        . '<a class="bzvo-ending-gain" href="#main" aria-label="Lên đầu trang">' . bzvo_icon('up') . '</a></div>';
}

function bzvo_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = bzvo_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(bzvo_url($key)) . '" class="' . trim(($key === 'stream' ? 'bzvo-at-live' : '') . ($on ? ' bzvo-at-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . bzvo_icon(BZVO_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="bzvo-dockbar" aria-label="Lối tắt">' . $html . '<button type="button" class="bzvo-navlist-togglebox" aria-controls="bzvo-margins" aria-expanded="false">' . bzvo_icon('menu') . '<span>Menu</span></button></nav>';
}
