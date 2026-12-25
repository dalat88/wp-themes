<?php
defined('ABSPATH') || exit;

function bzvi_shell_bar(): string
{
    return '<div class="bzvi-beam"><div class="bzvi-beam-inlay"><span class="bzvi-beam-dayitem">' . esc_html(bzvi_date_label(bzvi_today())) . ' · GMT+7</span><nav class="bzvi-beam-anchors" aria-label="Liên kết nhanh">' . bzvi_menu_links('top') . '</nav></div></div>';
}

function bzvi_shell_leagues(): string
{
    $here = (int) (bzvi_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (bzvi_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(bzvi_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . bzvi_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="bzvi-cups" aria-label="Giải đấu hàng đầu"><div class="bzvi-cups-inlay">' . $html . '</div></nav>';
}

function bzvi_shell_toggle(): string
{
    return '<button class="bzvi-minibtn bzvi-navlist-togglebox" type="button" aria-controls="bzvi-flank" aria-expanded="false" aria-label="Mở menu">' . bzvi_icon('menu') . '</button>';
}

function bzvi_shell_find(): string
{
    return '<form class="bzvi-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . bzvi_icon('search')
        . '<label class="screen-reader-text" for="bzvi-q">Tìm kiếm</label>'
        . '<input id="bzvi-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="bzvi-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="bzvi-relatedbox" id="bzvi-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function bzvi_shell_tools(): string
{
    $html = '<button class="bzvi-minibtn bzvi-summit-setup" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bzvi_icon('moon') . bzvi_icon('sun') . '</button>';
    return '<div class="bzvi-summit-toolbar">' . $html . bzvi_member_button() . '</div>';
}

function bzvi_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' bzvi-by-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (bzvi_menu('main') as $item) {
        $main .= $link($item, 'bzvi-flank-url') . bzvi_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (bzvi_menu_view($item['url']) === 'stream' ? '<i class="bzvi-bullet" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'bzvi-flank-url bzvi-flank-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (bzvi_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (bzvi_featured() as $id => $l) {
        $cups .= '<a class="bzvi-flank-cup' . ($here === $id ? ' bzvi-by-current' : '') . '" href="' . esc_url(bzvi_league_url($l)) . '"><span class="bzvi-flank-clubmark">' . bzvi_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = bzvi_menu_links('top');
    return '<aside class="bzvi-flank" id="bzvi-flank" aria-label="Điều hướng"><div class="bzvi-flank-frontline">' . bzvi_logo('bzvi-flank-crestmark')
        . '<button class="bzvi-minibtn bzvi-flank-shut" type="button" data-drawer-close aria-label="Đóng menu">' . bzvi_icon('close') . '</button></div>'
        . '<div class="bzvi-flank-scroller"><nav class="bzvi-flank-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="bzvi-flank-chapter" aria-labelledby="bzvi-rail-cups"><h2 class="bzvi-flank-titlebit" id="bzvi-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="bzvi-flank-chapter bzvi-flank-details" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="bzvi-flank-bedrock"><button class="bzvi-tonebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bzvi_icon('moon') . bzvi_icon('sun')
        . '<span class="bzvi-tonebtn-dark">Giao diện tối</span><span class="bzvi-tonebtn-light">Giao diện sáng</span></button><span class="bzvi-flank-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="bzvi-mask" data-drawer-close aria-hidden="true"></div>';
}

function bzvi_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (bzvi_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? bzvi_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="bzvi-bedrock-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function bzvi_shell_social(): string
{
    $html = '';
    foreach (bzvi_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="bzvi-bedrock-networks">' . $html . '</p>' : '';
}

function bzvi_shell_foot_bottom(): string
{
    return '<div class="bzvi-bedrock-bottom"><p class="bzvi-bedrock-content">© ' . esc_html(bzvi_today('Y') . ' ' . bzvi_brand() . '. ' . bzvi_design('footer_note')) . '</p>'
        . '<nav class="bzvi-bedrock-notices" aria-label="Chính sách">' . bzvi_menu_links('legal') . '</nav>'
        . '<a class="bzvi-bedrock-gain" href="#main" aria-label="Lên đầu trang">' . bzvi_icon('up') . '</a></div>';
}

function bzvi_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = bzvi_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(bzvi_url($key)) . '" class="' . trim(($key === 'stream' ? 'bzvi-by-live' : '') . ($on ? ' bzvi-by-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . bzvi_icon(BZVI_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="bzvi-bottomnav" aria-label="Lối tắt">' . $html . '<button type="button" class="bzvi-navlist-togglebox" aria-controls="bzvi-flank" aria-expanded="false">' . bzvi_icon('menu') . '<span>Menu</span></button></nav>';
}
