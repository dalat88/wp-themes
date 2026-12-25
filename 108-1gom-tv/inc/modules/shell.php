<?php
defined('ABSPATH') || exit;

function gotv_shell_toggle(): string
{
    return '<button class="gotv-roundbtn gotv-menulist-turnbtn" type="button" aria-controls="gotv-aisle" aria-expanded="false" aria-label="Mở menu">' . gotv_icon('menu') . '</button>';
}

function gotv_shell_find(): string
{
    return '<form class="gotv-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . gotv_icon('search')
        . '<label class="screen-reader-text" for="gotv-q">Tìm kiếm</label>'
        . '<input id="gotv-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="gotv-propose" aria-expanded="false" data-suggest>'
        . '<div class="gotv-propose" id="gotv-propose" role="region" aria-live="polite" hidden></div></form>';
}

function gotv_shell_tools(): string
{
    $html = '<button class="gotv-roundbtn gotv-upper-style" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . gotv_icon('moon') . gotv_icon('sun') . '</button>';
    return '<div class="gotv-upper-toolkit">' . $html . gotv_member_button() . '</div>';
}

function gotv_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' gotv-as-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (gotv_menu('main') as $item) {
        $main .= $link($item, 'gotv-aisle-jump') . gotv_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (gotv_menu_view($item['url']) === 'stream' ? '<i class="gotv-bullet" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'gotv-aisle-jump gotv-aisle-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (gotv_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (gotv_featured() as $id => $l) {
        $cups .= '<a class="gotv-aisle-cup' . ($here === $id ? ' gotv-as-current' : '') . '" href="' . esc_url(gotv_league_url($l)) . '"><span class="gotv-aisle-badge">' . gotv_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = gotv_menu_links('top');
    return '<aside class="gotv-aisle" id="gotv-aisle" aria-label="Điều hướng"><div class="gotv-aisle-crown">' . gotv_logo('gotv-aisle-symbol')
        . '<button class="gotv-roundbtn gotv-aisle-closing" type="button" data-drawer-close aria-label="Đóng menu">' . gotv_icon('close') . '</button></div>'
        . '<div class="gotv-aisle-slider"><nav class="gotv-aisle-pilot" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="gotv-aisle-partbox" aria-labelledby="gotv-rail-cups"><h2 class="gotv-aisle-titlebit" id="gotv-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="gotv-aisle-partbox gotv-aisle-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="gotv-aisle-ending"><button class="gotv-lightbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . gotv_icon('moon') . gotv_icon('sun')
        . '<span class="gotv-lightbtn-dark">Giao diện tối</span><span class="gotv-lightbtn-light">Giao diện sáng</span></button><span class="gotv-aisle-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="gotv-screenlayer" data-drawer-close aria-hidden="true"></div>';
}

function gotv_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (gotv_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? gotv_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="gotv-ending-stackcol" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function gotv_shell_social(): string
{
    $html = '';
    foreach (gotv_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="gotv-ending-sharebar">' . $html . '</p>' : '';
}

function gotv_shell_foot_bottom(): string
{
    return '<div class="gotv-ending-bottom"><p class="gotv-ending-writing">© ' . esc_html(gotv_today('Y') . ' ' . gotv_brand() . '. ' . gotv_design('footer_note')) . '</p>'
        . '<nav class="gotv-ending-policy" aria-label="Chính sách">' . gotv_menu_links('legal') . '</nav>'
        . '<a class="gotv-ending-grow" href="#main" aria-label="Lên đầu trang">' . gotv_icon('up') . '</a></div>';
}

function gotv_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = gotv_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(gotv_url($key)) . '" class="' . trim(($key === 'stream' ? 'gotv-as-live' : '') . ($on ? ' gotv-as-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . gotv_icon(GOTV_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="gotv-dockbar" aria-label="Lối tắt">' . $html . '<button type="button" class="gotv-menulist-turnbtn" aria-controls="gotv-aisle" aria-expanded="false">' . gotv_icon('menu') . '<span>Menu</span></button></nav>';
}
