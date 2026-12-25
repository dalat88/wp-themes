<?php
defined('ABSPATH') || exit;

function tls_shell_toggle(): string
{
    return '<button class="tls-minibtn tls-commands-onoff" type="button" aria-controls="tls-column" aria-expanded="false" aria-label="Mở menu">' . tls_icon('menu') . '</button>';
}

function tls_shell_find(): string
{
    return '<form class="tls-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . tls_icon('search')
        . '<label class="screen-reader-text" for="tls-q">Tìm kiếm</label>'
        . '<input id="tls-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="tls-propose" aria-expanded="false" data-suggest>'
        . '<div class="tls-propose" id="tls-propose" role="region" aria-live="polite" hidden></div></form>';
}

function tls_shell_tools(): string
{
    $html = '<button class="tls-minibtn tls-upper-method" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . tls_icon('moon') . tls_icon('sun') . '</button>';
    return '<div class="tls-upper-toolkit">' . $html . tls_member_button() . '</div>';
}

function tls_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' tls-by-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (tls_menu('main') as $item) {
        $main .= $link($item, 'tls-column-ref') . tls_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (tls_menu_view($item['url']) === 'stream' ? '<i class="tls-spot" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'tls-column-ref tls-column-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (tls_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (tls_featured() as $id => $l) {
        $cups .= '<a class="tls-column-cup' . ($here === $id ? ' tls-by-current' : '') . '" href="' . esc_url(tls_league_url($l)) . '"><span class="tls-column-teamlogo">' . tls_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = tls_menu_links('top');
    return '<aside class="tls-column" id="tls-column" aria-label="Điều hướng"><div class="tls-column-heading">' . tls_logo('tls-column-emblem')
        . '<button class="tls-minibtn tls-column-exit" type="button" data-drawer-close aria-label="Đóng menu">' . tls_icon('close') . '</button></div>'
        . '<div class="tls-column-roll"><nav class="tls-column-pilot" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="tls-column-region" aria-labelledby="tls-rail-cups"><h2 class="tls-column-caption" id="tls-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="tls-column-region tls-column-summary" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="tls-column-bedrock"><button class="tls-daynight" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . tls_icon('moon') . tls_icon('sun')
        . '<span class="tls-daynight-dark">Giao diện tối</span><span class="tls-daynight-light">Giao diện sáng</span></button><span class="tls-column-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="tls-mask" data-drawer-close aria-hidden="true"></div>';
}

function tls_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (tls_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? tls_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="tls-bedrock-stackcol" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function tls_shell_social(): string
{
    $html = '';
    foreach (tls_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="tls-bedrock-networks">' . $html . '</p>' : '';
}

function tls_shell_foot_bottom(): string
{
    return '<div class="tls-bedrock-bottom"><p class="tls-bedrock-prose">© ' . esc_html(tls_today('Y') . ' ' . tls_brand() . '. ' . tls_design('footer_note')) . '</p>'
        . '<nav class="tls-bedrock-policy" aria-label="Chính sách">' . tls_menu_links('legal') . '</nav>'
        . '<a class="tls-bedrock-rise" href="#main" aria-label="Lên đầu trang">' . tls_icon('up') . '</a></div>';
}

function tls_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = tls_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(tls_url($key)) . '" class="' . trim(($key === 'stream' ? 'tls-by-live' : '') . ($on ? ' tls-by-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . tls_icon(TLS_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="tls-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="tls-commands-onoff" aria-controls="tls-column" aria-expanded="false">' . tls_icon('menu') . '<span>Menu</span></button></nav>';
}
