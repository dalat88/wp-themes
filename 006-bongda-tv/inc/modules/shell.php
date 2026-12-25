<?php
defined('ABSPATH') || exit;

function bdtv_shell_bar(): string
{
    return '<div class="bdtv-rod"><div class="bdtv-rod-inner"><span class="bdtv-rod-dayitem">' . esc_html(bdtv_date_label(bdtv_today())) . ' · GMT+7</span><nav class="bdtv-rod-shortcuts" aria-label="Liên kết nhanh">' . bdtv_menu_links('top') . '</nav></div></div>';
}

function bdtv_shell_leagues(): string
{
    $here = (int) (bdtv_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (bdtv_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(bdtv_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . bdtv_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="bdtv-cups" aria-label="Giải đấu hàng đầu"><div class="bdtv-cups-inner">' . $html . '</div></nav>';
}

function bdtv_shell_toggle(): string
{
    return '<button class="bdtv-roundbtn bdtv-choices-switchbtn" type="button" aria-controls="bdtv-lateral" aria-expanded="false" aria-label="Mở menu">' . bdtv_icon('menu') . '</button>';
}

function bdtv_shell_find(): string
{
    return '<form class="bdtv-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . bdtv_icon('search')
        . '<label class="screen-reader-text" for="bdtv-q">Tìm kiếm</label>'
        . '<input id="bdtv-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="bdtv-related" aria-expanded="false" data-suggest>'
        . '<div class="bdtv-related" id="bdtv-related" role="region" aria-live="polite" hidden></div></form>';
}

function bdtv_shell_tools(): string
{
    $html = '<button class="bdtv-roundbtn bdtv-upper-setup" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bdtv_icon('moon') . bdtv_icon('sun') . '</button>';
    return '<div class="bdtv-upper-toolkit">' . $html . bdtv_member_button() . '</div>';
}

function bdtv_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' bdtv-st-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (bdtv_menu('main') as $item) {
        $main .= $link($item, 'bdtv-lateral-anchor') . bdtv_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (bdtv_menu_view($item['url']) === 'stream' ? '<i class="bdtv-speck" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'bdtv-lateral-anchor bdtv-lateral-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (bdtv_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (bdtv_featured() as $id => $l) {
        $cups .= '<a class="bdtv-lateral-cup' . ($here === $id ? ' bdtv-st-current' : '') . '" href="' . esc_url(bdtv_league_url($l)) . '"><span class="bdtv-lateral-badge">' . bdtv_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = bdtv_menu_links('top');
    return '<aside class="bdtv-lateral" id="bdtv-lateral" aria-label="Điều hướng"><div class="bdtv-lateral-upperbar">' . bdtv_logo('bdtv-lateral-symbol')
        . '<button class="bdtv-roundbtn bdtv-lateral-dismiss" type="button" data-drawer-close aria-label="Đóng menu">' . bdtv_icon('close') . '</button></div>'
        . '<div class="bdtv-lateral-scroller"><nav class="bdtv-lateral-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="bdtv-lateral-partbox" aria-labelledby="bdtv-rail-cups"><h2 class="bdtv-lateral-caption" id="bdtv-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="bdtv-lateral-partbox bdtv-lateral-facts" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="bdtv-lateral-bedrock"><button class="bdtv-daynight" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bdtv_icon('moon') . bdtv_icon('sun')
        . '<span class="bdtv-daynight-dark">Giao diện tối</span><span class="bdtv-daynight-light">Giao diện sáng</span></button><span class="bdtv-lateral-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="bdtv-shadebox" data-drawer-close aria-hidden="true"></div>';
}

function bdtv_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (bdtv_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? bdtv_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="bdtv-bedrock-pillar" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function bdtv_shell_social(): string
{
    $html = '';
    foreach (bdtv_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="bdtv-bedrock-networks">' . $html . '</p>' : '';
}

function bdtv_shell_foot_bottom(): string
{
    return '<div class="bdtv-bedrock-bottom"><p class="bdtv-bedrock-wording">© ' . esc_html(bdtv_today('Y') . ' ' . bdtv_brand() . '. ' . bdtv_design('footer_note')) . '</p>'
        . '<nav class="bdtv-bedrock-lawbox" aria-label="Chính sách">' . bdtv_menu_links('legal') . '</nav>'
        . '<a class="bdtv-bedrock-higher" href="#main" aria-label="Lên đầu trang">' . bdtv_icon('up') . '</a></div>';
}

function bdtv_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = bdtv_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(bdtv_url($key)) . '" class="' . trim(($key === 'stream' ? 'bdtv-st-live' : '') . ($on ? ' bdtv-st-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . bdtv_icon(BDTV_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="bdtv-dockbar" aria-label="Lối tắt">' . $html . '<button type="button" class="bdtv-choices-switchbtn" aria-controls="bdtv-lateral" aria-expanded="false">' . bdtv_icon('menu') . '<span>Menu</span></button></nav>';
}
