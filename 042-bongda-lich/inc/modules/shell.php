<?php
defined('ABSPATH') || exit;

function bdli_shell_bar(): string
{
    return '<div class="bdli-rod"><div class="bdli-rod-inset"><span class="bdli-rod-thisday">' . esc_html(bdli_date_label(bdli_today())) . ' · GMT+7</span><nav class="bdli-rod-refs" aria-label="Liên kết nhanh">' . bdli_menu_links('top') . '</nav></div></div>';
}

function bdli_shell_leagues(): string
{
    $here = (int) (bdli_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (bdli_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(bdli_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . bdli_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="bdli-cups" aria-label="Giải đấu hàng đầu"><div class="bdli-cups-inset">' . $html . '</div></nav>';
}

function bdli_shell_toggle(): string
{
    return '<button class="bdli-tinybtn bdli-commands-switchbtn" type="button" aria-controls="bdli-sidestrip" aria-expanded="false" aria-label="Mở menu">' . bdli_icon('menu') . '</button>';
}

function bdli_shell_find(): string
{
    return '<form class="bdli-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . bdli_icon('search')
        . '<label class="screen-reader-text" for="bdli-q">Tìm kiếm</label>'
        . '<input id="bdli-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="bdli-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="bdli-relatedbox" id="bdli-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function bdli_shell_tools(): string
{
    $html = '<button class="bdli-tinybtn bdli-high-manner" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bdli_icon('moon') . bdli_icon('sun') . '</button>';
    return '<div class="bdli-high-gear">' . $html . bdli_member_button() . '</div>';
}

function bdli_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' bdli-at-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (bdli_menu('main') as $item) {
        $main .= $link($item, 'bdli-sidestrip-ref') . bdli_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (bdli_menu_view($item['url']) === 'stream' ? '<i class="bdli-speck" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'bdli-sidestrip-ref bdli-sidestrip-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (bdli_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (bdli_featured() as $id => $l) {
        $cups .= '<a class="bdli-sidestrip-cup' . ($here === $id ? ' bdli-at-current' : '') . '" href="' . esc_url(bdli_league_url($l)) . '"><span class="bdli-sidestrip-shield">' . bdli_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = bdli_menu_links('top');
    return '<aside class="bdli-sidestrip" id="bdli-sidestrip" aria-label="Điều hướng"><div class="bdli-sidestrip-masthead">' . bdli_logo('bdli-sidestrip-trademark')
        . '<button class="bdli-tinybtn bdli-sidestrip-shut" type="button" data-drawer-close aria-label="Đóng menu">' . bdli_icon('close') . '</button></div>'
        . '<div class="bdli-sidestrip-swipe"><nav class="bdli-sidestrip-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="bdli-sidestrip-area" aria-labelledby="bdli-rail-cups"><h2 class="bdli-sidestrip-caption" id="bdli-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="bdli-sidestrip-area bdli-sidestrip-facts" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="bdli-sidestrip-underside"><button class="bdli-daynight" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bdli_icon('moon') . bdli_icon('sun')
        . '<span class="bdli-daynight-dark">Giao diện tối</span><span class="bdli-daynight-light">Giao diện sáng</span></button><span class="bdli-sidestrip-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="bdli-shadebox" data-drawer-close aria-hidden="true"></div>';
}

function bdli_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (bdli_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? bdli_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="bdli-underside-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function bdli_shell_social(): string
{
    $html = '';
    foreach (bdli_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="bdli-underside-community">' . $html . '</p>' : '';
}

function bdli_shell_foot_bottom(): string
{
    return '<div class="bdli-underside-bottom"><p class="bdli-underside-passage">© ' . esc_html(bdli_today('Y') . ' ' . bdli_brand() . '. ' . bdli_design('footer_note')) . '</p>'
        . '<nav class="bdli-underside-notices" aria-label="Chính sách">' . bdli_menu_links('legal') . '</nav>'
        . '<a class="bdli-underside-gain" href="#main" aria-label="Lên đầu trang">' . bdli_icon('up') . '</a></div>';
}

function bdli_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = bdli_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(bdli_url($key)) . '" class="' . trim(($key === 'stream' ? 'bdli-at-live' : '') . ($on ? ' bdli-at-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . bdli_icon(BDLI_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="bdli-bottomnav" aria-label="Lối tắt">' . $html . '<button type="button" class="bdli-commands-switchbtn" aria-controls="bdli-sidestrip" aria-expanded="false">' . bdli_icon('menu') . '<span>Menu</span></button></nav>';
}
