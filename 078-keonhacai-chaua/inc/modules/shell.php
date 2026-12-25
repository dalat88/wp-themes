<?php
defined('ABSPATH') || exit;

function knah_shell_toggle(): string
{
    return '<button class="knah-iconbtn knah-navlist-onoff" type="button" aria-controls="knah-bench" aria-expanded="false" aria-label="Mở menu">' . knah_icon('menu') . '</button>';
}

function knah_shell_find(): string
{
    return '<form class="knah-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . knah_icon('search')
        . '<label class="screen-reader-text" for="knah-q">Tìm kiếm</label>'
        . '<input id="knah-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="knah-recommend" aria-expanded="false" data-suggest>'
        . '<div class="knah-recommend" id="knah-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function knah_shell_tools(): string
{
    $html = '<button class="knah-iconbtn knah-high-setup" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knah_icon('moon') . knah_icon('sun') . '</button>';
    return '<div class="knah-high-toolkit">' . $html . knah_member_button() . '</div>';
}

function knah_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' knah-st-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (knah_menu('main') as $item) {
        $main .= $link($item, 'knah-bench-anchor') . knah_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (knah_menu_view($item['url']) === 'stream' ? '<i class="knah-speck" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'knah-bench-anchor knah-bench-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (knah_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (knah_featured() as $id => $l) {
        $cups .= '<a class="knah-bench-cup' . ($here === $id ? ' knah-st-current' : '') . '" href="' . esc_url(knah_league_url($l)) . '"><span class="knah-bench-insignia">' . knah_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = knah_menu_links('top');
    return '<aside class="knah-bench" id="knah-bench" aria-label="Điều hướng"><div class="knah-bench-frontline">' . knah_logo('knah-bench-emblem')
        . '<button class="knah-iconbtn knah-bench-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . knah_icon('close') . '</button></div>'
        . '<div class="knah-bench-glide"><nav class="knah-bench-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="knah-bench-chapter" aria-labelledby="knah-rail-cups"><h2 class="knah-bench-titlebit" id="knah-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="knah-bench-chapter knah-bench-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="knah-bench-ending"><button class="knah-lightbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knah_icon('moon') . knah_icon('sun')
        . '<span class="knah-lightbtn-dark">Giao diện tối</span><span class="knah-lightbtn-light">Giao diện sáng</span></button><span class="knah-bench-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="knah-dimlayer" data-drawer-close aria-hidden="true"></div>';
}

function knah_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (knah_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? knah_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="knah-ending-pillar" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function knah_shell_social(): string
{
    $html = '';
    foreach (knah_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="knah-ending-networks">' . $html . '</p>' : '';
}

function knah_shell_foot_bottom(): string
{
    return '<div class="knah-ending-bottom"><p class="knah-ending-wording">© ' . esc_html(knah_today('Y') . ' ' . knah_brand() . '. ' . knah_design('footer_note')) . '</p>'
        . '<nav class="knah-ending-rules" aria-label="Chính sách">' . knah_menu_links('legal') . '</nav>'
        . '<a class="knah-ending-grow" href="#main" aria-label="Lên đầu trang">' . knah_icon('up') . '</a></div>';
}

function knah_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = knah_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(knah_url($key)) . '" class="' . trim(($key === 'stream' ? 'knah-st-live' : '') . ($on ? ' knah-st-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . knah_icon(KNAH_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="knah-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="knah-navlist-onoff" aria-controls="knah-bench" aria-expanded="false">' . knah_icon('menu') . '<span>Menu</span></button></nav>';
}
