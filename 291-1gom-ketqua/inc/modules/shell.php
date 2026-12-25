<?php
defined('ABSPATH') || exit;

function gokq_shell_toggle(): string
{
    return '<button class="gokq-glyphbtn gokq-menubox-swapbtn" type="button" aria-controls="gokq-sidestrip" aria-expanded="false" aria-label="Mở menu">' . gokq_icon('menu') . '</button>';
}

function gokq_shell_find(): string
{
    return '<form class="gokq-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . gokq_icon('search')
        . '<label class="screen-reader-text" for="gokq-q">Tìm kiếm</label>'
        . '<input id="gokq-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="gokq-related" aria-expanded="false" data-suggest>'
        . '<div class="gokq-related" id="gokq-related" role="region" aria-live="polite" hidden></div></form>';
}

function gokq_shell_tools(): string
{
    $html = '<button class="gokq-glyphbtn gokq-high-manner" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . gokq_icon('moon') . gokq_icon('sun') . '</button>';
    return '<div class="gokq-high-kit">' . $html . gokq_member_button() . '</div>';
}

function gokq_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' gokq-so-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (gokq_menu('main') as $item) {
        $main .= $link($item, 'gokq-sidestrip-url') . gokq_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (gokq_menu_view($item['url']) === 'stream' ? '<i class="gokq-bullet" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'gokq-sidestrip-url gokq-sidestrip-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (gokq_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (gokq_featured() as $id => $l) {
        $cups .= '<a class="gokq-sidestrip-cup' . ($here === $id ? ' gokq-so-current' : '') . '" href="' . esc_url(gokq_league_url($l)) . '"><span class="gokq-sidestrip-teamlogo">' . gokq_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = gokq_menu_links('top');
    return '<aside class="gokq-sidestrip" id="gokq-sidestrip" aria-label="Điều hướng"><div class="gokq-sidestrip-masthead">' . gokq_logo('gokq-sidestrip-emblem')
        . '<button class="gokq-glyphbtn gokq-sidestrip-exit" type="button" data-drawer-close aria-label="Đóng menu">' . gokq_icon('close') . '</button></div>'
        . '<div class="gokq-sidestrip-slider"><nav class="gokq-sidestrip-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="gokq-sidestrip-partbox" aria-labelledby="gokq-rail-cups"><h2 class="gokq-sidestrip-caption" id="gokq-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="gokq-sidestrip-partbox gokq-sidestrip-data" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="gokq-sidestrip-underside"><button class="gokq-tonebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . gokq_icon('moon') . gokq_icon('sun')
        . '<span class="gokq-tonebtn-dark">Giao diện tối</span><span class="gokq-tonebtn-light">Giao diện sáng</span></button><span class="gokq-sidestrip-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="gokq-shadebox" data-drawer-close aria-hidden="true"></div>';
}

function gokq_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (gokq_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? gokq_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="gokq-underside-colbox" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function gokq_shell_social(): string
{
    $html = '';
    foreach (gokq_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="gokq-underside-community">' . $html . '</p>' : '';
}

function gokq_shell_foot_bottom(): string
{
    return '<div class="gokq-underside-bottom"><p class="gokq-underside-prose">© ' . esc_html(gokq_today('Y') . ' ' . gokq_brand() . '. ' . gokq_design('footer_note')) . '</p>'
        . '<nav class="gokq-underside-policy" aria-label="Chính sách">' . gokq_menu_links('legal') . '</nav>'
        . '<a class="gokq-underside-higher" href="#main" aria-label="Lên đầu trang">' . gokq_icon('up') . '</a></div>';
}

function gokq_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = gokq_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(gokq_url($key)) . '" class="' . trim(($key === 'stream' ? 'gokq-so-live' : '') . ($on ? ' gokq-so-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . gokq_icon(GOKQ_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="gokq-bottombar" aria-label="Lối tắt">' . $html . '<button type="button" class="gokq-menubox-swapbtn" aria-controls="gokq-sidestrip" aria-expanded="false">' . gokq_icon('menu') . '<span>Menu</span></button></nav>';
}
