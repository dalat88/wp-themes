<?php
defined('ABSPATH') || exit;

function knts_shell_toggle(): string
{
    return '<button class="knts-tinybtn knts-menulist-switchbtn" type="button" aria-controls="knts-sidecol" aria-expanded="false" aria-label="Mở menu">' . knts_icon('menu') . '</button>';
}

function knts_shell_find(): string
{
    return '<form class="knts-discover" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . knts_icon('search')
        . '<label class="screen-reader-text" for="knts-q">Tìm kiếm</label>'
        . '<input id="knts-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="knts-recommend" aria-expanded="false" data-suggest>'
        . '<div class="knts-recommend" id="knts-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function knts_shell_tools(): string
{
    $html = '<button class="knts-tinybtn knts-high-setup" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knts_icon('moon') . knts_icon('sun') . '</button>';
    return '<div class="knts-high-toolbar">' . $html . knts_member_button() . '</div>';
}

function knts_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' knts-at-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (knts_menu('main') as $item) {
        $main .= $link($item, 'knts-sidecol-jump') . knts_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (knts_menu_view($item['url']) === 'stream' ? '<i class="knts-bullet" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'knts-sidecol-jump knts-sidecol-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (knts_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (knts_featured() as $id => $l) {
        $cups .= '<a class="knts-sidecol-cup' . ($here === $id ? ' knts-at-current' : '') . '" href="' . esc_url(knts_league_url($l)) . '"><span class="knts-sidecol-coat">' . knts_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = knts_menu_links('top');
    return '<aside class="knts-sidecol" id="knts-sidecol" aria-label="Điều hướng"><div class="knts-sidecol-toprow">' . knts_logo('knts-sidecol-logotype')
        . '<button class="knts-tinybtn knts-sidecol-exit" type="button" data-drawer-close aria-label="Đóng menu">' . knts_icon('close') . '</button></div>'
        . '<div class="knts-sidecol-glide"><nav class="knts-sidecol-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="knts-sidecol-chapter" aria-labelledby="knts-rail-cups"><h2 class="knts-sidecol-namebox" id="knts-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="knts-sidecol-chapter knts-sidecol-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="knts-sidecol-tailend"><button class="knts-daynight" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knts_icon('moon') . knts_icon('sun')
        . '<span class="knts-daynight-dark">Giao diện tối</span><span class="knts-daynight-light">Giao diện sáng</span></button><span class="knts-sidecol-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="knts-dimlayer" data-drawer-close aria-hidden="true"></div>';
}

function knts_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (knts_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? knts_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="knts-tailend-lane" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function knts_shell_social(): string
{
    $html = '';
    foreach (knts_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="knts-tailend-sharebar">' . $html . '</p>' : '';
}

function knts_shell_foot_bottom(): string
{
    return '<div class="knts-tailend-bottom"><p class="knts-tailend-wording">© ' . esc_html(knts_today('Y') . ' ' . knts_brand() . '. ' . knts_design('footer_note')) . '</p>'
        . '<nav class="knts-tailend-terms" aria-label="Chính sách">' . knts_menu_links('legal') . '</nav>'
        . '<a class="knts-tailend-climb" href="#main" aria-label="Lên đầu trang">' . knts_icon('up') . '</a></div>';
}

function knts_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = knts_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(knts_url($key)) . '" class="' . trim(($key === 'stream' ? 'knts-at-live' : '') . ($on ? ' knts-at-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . knts_icon(KNTS_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="knts-thumbbar" aria-label="Lối tắt">' . $html . '<button type="button" class="knts-menulist-switchbtn" aria-controls="knts-sidecol" aria-expanded="false">' . knts_icon('menu') . '<span>Menu</span></button></nav>';
}
