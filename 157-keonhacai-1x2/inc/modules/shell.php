<?php
defined('ABSPATH') || exit;

function knmw_shell_toggle(): string
{
    return '<button class="knmw-minibtn knmw-menulist-onoff" type="button" aria-controls="knmw-column" aria-expanded="false" aria-label="Mở menu">' . knmw_icon('menu') . '</button>';
}

function knmw_shell_find(): string
{
    return '<form class="knmw-discover" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . knmw_icon('search')
        . '<label class="screen-reader-text" for="knmw-q">Tìm kiếm</label>'
        . '<input id="knmw-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="knmw-propose" aria-expanded="false" data-suggest>'
        . '<div class="knmw-propose" id="knmw-propose" role="region" aria-live="polite" hidden></div></form>';
}

function knmw_shell_tools(): string
{
    $html = '<button class="knmw-minibtn knmw-upper-method" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knmw_icon('moon') . knmw_icon('sun') . '</button>';
    return '<div class="knmw-upper-toolkit">' . $html . knmw_member_button() . '</div>';
}

function knmw_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' knmw-so-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (knmw_menu('main') as $item) {
        $main .= $link($item, 'knmw-column-path') . knmw_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (knmw_menu_view($item['url']) === 'stream' ? '<i class="knmw-bullet" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'knmw-column-path knmw-column-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (knmw_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (knmw_featured() as $id => $l) {
        $cups .= '<a class="knmw-column-cup' . ($here === $id ? ' knmw-so-current' : '') . '" href="' . esc_url(knmw_league_url($l)) . '"><span class="knmw-column-insignia">' . knmw_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = knmw_menu_links('top');
    return '<aside class="knmw-column" id="knmw-column" aria-label="Điều hướng"><div class="knmw-column-titlebar">' . knmw_logo('knmw-column-emblem')
        . '<button class="knmw-minibtn knmw-column-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . knmw_icon('close') . '</button></div>'
        . '<div class="knmw-column-glide"><nav class="knmw-column-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="knmw-column-section" aria-labelledby="knmw-rail-cups"><h2 class="knmw-column-lettering" id="knmw-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="knmw-column-section knmw-column-facts" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="knmw-column-ending"><button class="knmw-lightbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knmw_icon('moon') . knmw_icon('sun')
        . '<span class="knmw-lightbtn-dark">Giao diện tối</span><span class="knmw-lightbtn-light">Giao diện sáng</span></button><span class="knmw-column-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="knmw-dimlayer" data-drawer-close aria-hidden="true"></div>';
}

function knmw_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (knmw_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? knmw_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="knmw-ending-pillar" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function knmw_shell_social(): string
{
    $html = '';
    foreach (knmw_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="knmw-ending-networks">' . $html . '</p>' : '';
}

function knmw_shell_foot_bottom(): string
{
    return '<div class="knmw-ending-bottom"><p class="knmw-ending-prose">© ' . esc_html(knmw_today('Y') . ' ' . knmw_brand() . '. ' . knmw_design('footer_note')) . '</p>'
        . '<nav class="knmw-ending-rules" aria-label="Chính sách">' . knmw_menu_links('legal') . '</nav>'
        . '<a class="knmw-ending-gain" href="#main" aria-label="Lên đầu trang">' . knmw_icon('up') . '</a></div>';
}

function knmw_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = knmw_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(knmw_url($key)) . '" class="' . trim(($key === 'stream' ? 'knmw-so-live' : '') . ($on ? ' knmw-so-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . knmw_icon(KNMW_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="knmw-thumbbar" aria-label="Lối tắt">' . $html . '<button type="button" class="knmw-menulist-onoff" aria-controls="knmw-column" aria-expanded="false">' . knmw_icon('menu') . '<span>Menu</span></button></nav>';
}
