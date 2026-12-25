<?php
defined('ABSPATH') || exit;

function skn_shell_toggle(): string
{
    return '<button class="skn-tinybtn skn-dropdown-togglebox" type="button" aria-controls="skn-siding" aria-expanded="false" aria-label="Mở menu">' . skn_icon('menu') . '</button>';
}

function skn_shell_find(): string
{
    return '<form class="skn-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . skn_icon('search')
        . '<label class="screen-reader-text" for="skn-q">Tìm kiếm</label>'
        . '<input id="skn-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="skn-recommend" aria-expanded="false" data-suggest>'
        . '<div class="skn-recommend" id="skn-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function skn_shell_tools(): string
{
    $html = '<button class="skn-tinybtn skn-summit-modality" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . skn_icon('moon') . skn_icon('sun') . '</button>';
    return '<div class="skn-summit-toolkit">' . $html . skn_member_button() . '</div>';
}

function skn_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' skn-by-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (skn_menu('main') as $item) {
        $main .= $link($item, 'skn-siding-path') . skn_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (skn_menu_view($item['url']) === 'stream' ? '<i class="skn-speck" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'skn-siding-path skn-siding-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (skn_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (skn_featured() as $id => $l) {
        $cups .= '<a class="skn-siding-cup' . ($here === $id ? ' skn-by-current' : '') . '" href="' . esc_url(skn_league_url($l)) . '"><span class="skn-siding-shield">' . skn_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = skn_menu_links('top');
    return '<aside class="skn-siding" id="skn-siding" aria-label="Điều hướng"><div class="skn-siding-toprow">' . skn_logo('skn-siding-badge')
        . '<button class="skn-tinybtn skn-siding-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . skn_icon('close') . '</button></div>'
        . '<div class="skn-siding-glide"><nav class="skn-siding-compass" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="skn-siding-area" aria-labelledby="skn-rail-cups"><h2 class="skn-siding-tagtext" id="skn-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="skn-siding-area skn-siding-details" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="skn-siding-ending"><button class="skn-tonebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . skn_icon('moon') . skn_icon('sun')
        . '<span class="skn-tonebtn-dark">Giao diện tối</span><span class="skn-tonebtn-light">Giao diện sáng</span></button><span class="skn-siding-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="skn-dimlayer" data-drawer-close aria-hidden="true"></div>';
}

function skn_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (skn_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? skn_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="skn-ending-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function skn_shell_social(): string
{
    $html = '';
    foreach (skn_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="skn-ending-networks">' . $html . '</p>' : '';
}

function skn_shell_foot_bottom(): string
{
    return '<div class="skn-ending-bottom"><p class="skn-ending-writing">© ' . esc_html(skn_today('Y') . ' ' . skn_brand() . '. ' . skn_design('footer_note')) . '</p>'
        . '<nav class="skn-ending-terms" aria-label="Chính sách">' . skn_menu_links('legal') . '</nav>'
        . '<a class="skn-ending-grow" href="#main" aria-label="Lên đầu trang">' . skn_icon('up') . '</a></div>';
}

function skn_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = skn_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(skn_url($key)) . '" class="' . trim(($key === 'stream' ? 'skn-by-live' : '') . ($on ? ' skn-by-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . skn_icon(SKN_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="skn-bottombar" aria-label="Lối tắt">' . $html . '<button type="button" class="skn-dropdown-togglebox" aria-controls="skn-siding" aria-expanded="false">' . skn_icon('menu') . '<span>Menu</span></button></nav>';
}
