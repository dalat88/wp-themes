<?php
defined('ABSPATH') || exit;

function blu_shell_bar(): string
{
    return '<div class="blu-ledge"><div class="blu-ledge-inner"><span class="blu-ledge-daycell">' . esc_html(blu_date_label(blu_today())) . ' · GMT+7</span><nav class="blu-ledge-refs" aria-label="Liên kết nhanh">' . blu_menu_links('top') . '</nav></div></div>';
}

function blu_shell_leagues(): string
{
    $here = (int) (blu_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (blu_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(blu_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . blu_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="blu-cups" aria-label="Giải đấu hàng đầu"><div class="blu-cups-inner">' . $html . '</div></nav>';
}

function blu_shell_toggle(): string
{
    return '<button class="blu-roundbtn blu-menubox-togglebox" type="button" aria-controls="blu-sidecol" aria-expanded="false" aria-label="Mở menu">' . blu_icon('menu') . '</button>';
}

function blu_shell_find(): string
{
    return '<form class="blu-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . blu_icon('search')
        . '<label class="screen-reader-text" for="blu-q">Tìm kiếm</label>'
        . '<input id="blu-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="blu-related" aria-expanded="false" data-suggest>'
        . '<div class="blu-related" id="blu-related" role="region" aria-live="polite" hidden></div></form>';
}

function blu_shell_tools(): string
{
    $html = '<button class="blu-roundbtn blu-high-kind" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . blu_icon('moon') . blu_icon('sun') . '</button>';
    return '<div class="blu-high-kit">' . $html . blu_member_button() . '</div>';
}

function blu_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' blu-be-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (blu_menu('main') as $item) {
        $main .= $link($item, 'blu-sidecol-hyperlink') . blu_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (blu_menu_view($item['url']) === 'stream' ? '<i class="blu-bullet" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'blu-sidecol-hyperlink blu-sidecol-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (blu_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (blu_featured() as $id => $l) {
        $cups .= '<a class="blu-sidecol-cup' . ($here === $id ? ' blu-be-current' : '') . '" href="' . esc_url(blu_league_url($l)) . '"><span class="blu-sidecol-teamlogo">' . blu_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = blu_menu_links('top');
    return '<aside class="blu-sidecol" id="blu-sidecol" aria-label="Điều hướng"><div class="blu-sidecol-frontline">' . blu_logo('blu-sidecol-logotype')
        . '<button class="blu-roundbtn blu-sidecol-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . blu_icon('close') . '</button></div>'
        . '<div class="blu-sidecol-roll"><nav class="blu-sidecol-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="blu-sidecol-section" aria-labelledby="blu-rail-cups"><h2 class="blu-sidecol-tagtext" id="blu-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="blu-sidecol-section blu-sidecol-summary" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="blu-sidecol-bottomline"><button class="blu-themebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . blu_icon('moon') . blu_icon('sun')
        . '<span class="blu-themebtn-dark">Giao diện tối</span><span class="blu-themebtn-light">Giao diện sáng</span></button><span class="blu-sidecol-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="blu-underlay" data-drawer-close aria-hidden="true"></div>';
}

function blu_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (blu_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? blu_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="blu-bottomline-column" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function blu_shell_social(): string
{
    $html = '';
    foreach (blu_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="blu-bottomline-share">' . $html . '</p>' : '';
}

function blu_shell_foot_bottom(): string
{
    return '<div class="blu-bottomline-bottom"><p class="blu-bottomline-writing">© ' . esc_html(blu_today('Y') . ' ' . blu_brand() . '. ' . blu_design('footer_note')) . '</p>'
        . '<nav class="blu-bottomline-rules" aria-label="Chính sách">' . blu_menu_links('legal') . '</nav>'
        . '<a class="blu-bottomline-grow" href="#main" aria-label="Lên đầu trang">' . blu_icon('up') . '</a></div>';
}

function blu_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = blu_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(blu_url($key)) . '" class="' . trim(($key === 'stream' ? 'blu-be-live' : '') . ($on ? ' blu-be-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . blu_icon(BLU_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="blu-mobilebar" aria-label="Lối tắt">' . $html . '<button type="button" class="blu-menubox-togglebox" aria-controls="blu-sidecol" aria-expanded="false">' . blu_icon('menu') . '<span>Menu</span></button></nav>';
}
