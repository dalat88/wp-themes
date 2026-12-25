<?php
defined('ABSPATH') || exit;

function utli_shell_toggle(): string
{
    return '<button class="utli-tinybtn utli-dropdown-togglebox" type="button" aria-controls="utli-sidestrip" aria-expanded="false" aria-label="Mở menu">' . utli_icon('menu') . '</button>';
}

function utli_shell_find(): string
{
    return '<form class="utli-searchbox" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . utli_icon('search')
        . '<label class="screen-reader-text" for="utli-q">Tìm kiếm</label>'
        . '<input id="utli-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="utli-related" aria-expanded="false" data-suggest>'
        . '<div class="utli-related" id="utli-related" role="region" aria-live="polite" hidden></div></form>';
}

function utli_shell_tools(): string
{
    $html = '<button class="utli-tinybtn utli-apex-manner" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . utli_icon('moon') . utli_icon('sun') . '</button>';
    return '<div class="utli-apex-kit">' . $html . utli_member_button() . '</div>';
}

function utli_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' utli-may-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (utli_menu('main') as $item) {
        $main .= $link($item, 'utli-sidestrip-ref') . utli_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (utli_menu_view($item['url']) === 'stream' ? '<i class="utli-point" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'utli-sidestrip-ref utli-sidestrip-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (utli_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (utli_featured() as $id => $l) {
        $cups .= '<a class="utli-sidestrip-cup' . ($here === $id ? ' utli-may-current' : '') . '" href="' . esc_url(utli_league_url($l)) . '"><span class="utli-sidestrip-clubmark">' . utli_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = utli_menu_links('top');
    return '<aside class="utli-sidestrip" id="utli-sidestrip" aria-label="Điều hướng"><div class="utli-sidestrip-frontline">' . utli_logo('utli-sidestrip-logotype')
        . '<button class="utli-tinybtn utli-sidestrip-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . utli_icon('close') . '</button></div>'
        . '<div class="utli-sidestrip-swipe"><nav class="utli-sidestrip-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="utli-sidestrip-chapter" aria-labelledby="utli-rail-cups"><h2 class="utli-sidestrip-tagtext" id="utli-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="utli-sidestrip-chapter utli-sidestrip-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="utli-sidestrip-plinth"><button class="utli-skinbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . utli_icon('moon') . utli_icon('sun')
        . '<span class="utli-skinbtn-dark">Giao diện tối</span><span class="utli-skinbtn-light">Giao diện sáng</span></button><span class="utli-sidestrip-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="utli-shadebox" data-drawer-close aria-hidden="true"></div>';
}

function utli_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (utli_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? utli_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="utli-plinth-column" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function utli_shell_social(): string
{
    $html = '';
    foreach (utli_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="utli-plinth-community">' . $html . '</p>' : '';
}

function utli_shell_foot_bottom(): string
{
    return '<div class="utli-plinth-bottom"><p class="utli-plinth-wording">© ' . esc_html(utli_today('Y') . ' ' . utli_brand() . '. ' . utli_design('footer_note')) . '</p>'
        . '<nav class="utli-plinth-terms" aria-label="Chính sách">' . utli_menu_links('legal') . '</nav>'
        . '<a class="utli-plinth-ascend" href="#main" aria-label="Lên đầu trang">' . utli_icon('up') . '</a></div>';
}

function utli_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = utli_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(utli_url($key)) . '" class="' . trim(($key === 'stream' ? 'utli-may-live' : '') . ($on ? ' utli-may-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . utli_icon(UTLI_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="utli-mobilebar" aria-label="Lối tắt">' . $html . '<button type="button" class="utli-dropdown-togglebox" aria-controls="utli-sidestrip" aria-expanded="false">' . utli_icon('menu') . '<span>Menu</span></button></nav>';
}
