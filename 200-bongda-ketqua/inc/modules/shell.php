<?php
defined('ABSPATH') || exit;

function bdkq_shell_bar(): string
{
    return '<div class="bdkq-beam"><div class="bdkq-beam-inbox"><span class="bdkq-beam-daybox">' . esc_html(bdkq_date_label(bdkq_today())) . ' · GMT+7</span><nav class="bdkq-beam-anchors" aria-label="Liên kết nhanh">' . bdkq_menu_links('top') . '</nav></div></div>';
}

function bdkq_shell_leagues(): string
{
    $here = (int) (bdkq_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (bdkq_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(bdkq_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . bdkq_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="bdkq-cups" aria-label="Giải đấu hàng đầu"><div class="bdkq-cups-inbox">' . $html . '</div></nav>';
}

function bdkq_shell_toggle(): string
{
    return '<button class="bdkq-glyphbtn bdkq-menulist-switchbtn" type="button" aria-controls="bdkq-lateral" aria-expanded="false" aria-label="Mở menu">' . bdkq_icon('menu') . '</button>';
}

function bdkq_shell_find(): string
{
    return '<form class="bdkq-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . bdkq_icon('search')
        . '<label class="screen-reader-text" for="bdkq-q">Tìm kiếm</label>'
        . '<input id="bdkq-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="bdkq-propose" aria-expanded="false" data-suggest>'
        . '<div class="bdkq-propose" id="bdkq-propose" role="region" aria-live="polite" hidden></div></form>';
}

function bdkq_shell_tools(): string
{
    $html = '<button class="bdkq-glyphbtn bdkq-upper-setup" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bdkq_icon('moon') . bdkq_icon('sun') . '</button>';
    return '<div class="bdkq-upper-toolbar">' . $html . bdkq_member_button() . '</div>';
}

function bdkq_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' bdkq-be-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (bdkq_menu('main') as $item) {
        $main .= $link($item, 'bdkq-lateral-anchor') . bdkq_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (bdkq_menu_view($item['url']) === 'stream' ? '<i class="bdkq-point" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'bdkq-lateral-anchor bdkq-lateral-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (bdkq_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (bdkq_featured() as $id => $l) {
        $cups .= '<a class="bdkq-lateral-cup' . ($here === $id ? ' bdkq-be-current' : '') . '" href="' . esc_url(bdkq_league_url($l)) . '"><span class="bdkq-lateral-insignia">' . bdkq_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = bdkq_menu_links('top');
    return '<aside class="bdkq-lateral" id="bdkq-lateral" aria-label="Điều hướng"><div class="bdkq-lateral-titlebar">' . bdkq_logo('bdkq-lateral-symbol')
        . '<button class="bdkq-glyphbtn bdkq-lateral-exit" type="button" data-drawer-close aria-label="Đóng menu">' . bdkq_icon('close') . '</button></div>'
        . '<div class="bdkq-lateral-glide"><nav class="bdkq-lateral-pilot" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="bdkq-lateral-area" aria-labelledby="bdkq-rail-cups"><h2 class="bdkq-lateral-caption" id="bdkq-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="bdkq-lateral-area bdkq-lateral-facts" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="bdkq-lateral-ground"><button class="bdkq-daynight" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bdkq_icon('moon') . bdkq_icon('sun')
        . '<span class="bdkq-daynight-dark">Giao diện tối</span><span class="bdkq-daynight-light">Giao diện sáng</span></button><span class="bdkq-lateral-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="bdkq-mask" data-drawer-close aria-hidden="true"></div>';
}

function bdkq_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (bdkq_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? bdkq_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="bdkq-ground-column" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function bdkq_shell_social(): string
{
    $html = '';
    foreach (bdkq_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="bdkq-ground-community">' . $html . '</p>' : '';
}

function bdkq_shell_foot_bottom(): string
{
    return '<div class="bdkq-ground-bottom"><p class="bdkq-ground-prose">© ' . esc_html(bdkq_today('Y') . ' ' . bdkq_brand() . '. ' . bdkq_design('footer_note')) . '</p>'
        . '<nav class="bdkq-ground-terms" aria-label="Chính sách">' . bdkq_menu_links('legal') . '</nav>'
        . '<a class="bdkq-ground-grow" href="#main" aria-label="Lên đầu trang">' . bdkq_icon('up') . '</a></div>';
}

function bdkq_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = bdkq_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(bdkq_url($key)) . '" class="' . trim(($key === 'stream' ? 'bdkq-be-live' : '') . ($on ? ' bdkq-be-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . bdkq_icon(BDKQ_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="bdkq-thumbbar" aria-label="Lối tắt">' . $html . '<button type="button" class="bdkq-menulist-switchbtn" aria-controls="bdkq-lateral" aria-expanded="false">' . bdkq_icon('menu') . '<span>Menu</span></button></nav>';
}
