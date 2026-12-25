<?php
defined('ABSPATH') || exit;

function utou_shell_toggle(): string
{
    return '<button class="utou-iconbtn utou-choices-turnbtn" type="button" aria-controls="utou-margins" aria-expanded="false" aria-label="Mở menu">' . utou_icon('menu') . '</button>';
}

function utou_shell_find(): string
{
    return '<form class="utou-searchbox" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . utou_icon('search')
        . '<label class="screen-reader-text" for="utou-q">Tìm kiếm</label>'
        . '<input id="utou-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="utou-related" aria-expanded="false" data-suggest>'
        . '<div class="utou-related" id="utou-related" role="region" aria-live="polite" hidden></div></form>';
}

function utou_shell_tools(): string
{
    $html = '<button class="utou-iconbtn utou-upper-method" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . utou_icon('moon') . utou_icon('sun') . '</button>';
    return '<div class="utou-upper-toolkit">' . $html . utou_member_button() . '</div>';
}

function utou_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' utou-be-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (utou_menu('main') as $item) {
        $main .= $link($item, 'utou-margins-jump') . utou_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (utou_menu_view($item['url']) === 'stream' ? '<i class="utou-spot" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'utou-margins-jump utou-margins-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (utou_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (utou_featured() as $id => $l) {
        $cups .= '<a class="utou-margins-cup' . ($here === $id ? ' utou-be-current' : '') . '" href="' . esc_url(utou_league_url($l)) . '"><span class="utou-margins-insignia">' . utou_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = utou_menu_links('top');
    return '<aside class="utou-margins" id="utou-margins" aria-label="Điều hướng"><div class="utou-margins-lintel">' . utou_logo('utou-margins-trademark')
        . '<button class="utou-iconbtn utou-margins-exit" type="button" data-drawer-close aria-label="Đóng menu">' . utou_icon('close') . '</button></div>'
        . '<div class="utou-margins-swipe"><nav class="utou-margins-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="utou-margins-partbox" aria-labelledby="utou-rail-cups"><h2 class="utou-margins-legend" id="utou-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="utou-margins-partbox utou-margins-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="utou-margins-bedrock"><button class="utou-themebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . utou_icon('moon') . utou_icon('sun')
        . '<span class="utou-themebtn-dark">Giao diện tối</span><span class="utou-themebtn-light">Giao diện sáng</span></button><span class="utou-margins-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="utou-screenlayer" data-drawer-close aria-hidden="true"></div>';
}

function utou_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (utou_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? utou_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="utou-bedrock-pillar" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function utou_shell_social(): string
{
    $html = '';
    foreach (utou_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="utou-bedrock-networks">' . $html . '</p>' : '';
}

function utou_shell_foot_bottom(): string
{
    return '<div class="utou-bedrock-bottom"><p class="utou-bedrock-content">© ' . esc_html(utou_today('Y') . ' ' . utou_brand() . '. ' . utou_design('footer_note')) . '</p>'
        . '<nav class="utou-bedrock-rules" aria-label="Chính sách">' . utou_menu_links('legal') . '</nav>'
        . '<a class="utou-bedrock-higher" href="#main" aria-label="Lên đầu trang">' . utou_icon('up') . '</a></div>';
}

function utou_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = utou_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(utou_url($key)) . '" class="' . trim(($key === 'stream' ? 'utou-be-live' : '') . ($on ? ' utou-be-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . utou_icon(UTOU_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="utou-bottomnav" aria-label="Lối tắt">' . $html . '<button type="button" class="utou-choices-turnbtn" aria-controls="utou-margins" aria-expanded="false">' . utou_icon('menu') . '<span>Menu</span></button></nav>';
}
