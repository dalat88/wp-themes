<?php
defined('ABSPATH') || exit;

function ncb_shell_toggle(): string
{
    return '<button class="ncb-roundbtn ncb-choices-switchbtn" type="button" aria-controls="ncb-siding" aria-expanded="false" aria-label="Mở menu">' . ncb_icon('menu') . '</button>';
}

function ncb_shell_find(): string
{
    return '<form class="ncb-discover" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . ncb_icon('search')
        . '<label class="screen-reader-text" for="ncb-q">Tìm kiếm</label>'
        . '<input id="ncb-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="ncb-propose" aria-expanded="false" data-suggest>'
        . '<div class="ncb-propose" id="ncb-propose" role="region" aria-live="polite" hidden></div></form>';
}

function ncb_shell_tools(): string
{
    $html = '<button class="ncb-roundbtn ncb-summit-kind" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . ncb_icon('moon') . ncb_icon('sun') . '</button>';
    return '<div class="ncb-summit-utilities">' . $html . ncb_member_button() . '</div>';
}

function ncb_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' ncb-so-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (ncb_menu('main') as $item) {
        $main .= $link($item, 'ncb-siding-hyperlink') . ncb_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (ncb_menu_view($item['url']) === 'stream' ? '<i class="ncb-pin" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'ncb-siding-hyperlink ncb-siding-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (ncb_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (ncb_featured() as $id => $l) {
        $cups .= '<a class="ncb-siding-cup' . ($here === $id ? ' ncb-so-current' : '') . '" href="' . esc_url(ncb_league_url($l)) . '"><span class="ncb-siding-clubmark">' . ncb_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = ncb_menu_links('top');
    return '<aside class="ncb-siding" id="ncb-siding" aria-label="Điều hướng"><div class="ncb-siding-heading">' . ncb_logo('ncb-siding-trademark')
        . '<button class="ncb-roundbtn ncb-siding-shut" type="button" data-drawer-close aria-label="Đóng menu">' . ncb_icon('close') . '</button></div>'
        . '<div class="ncb-siding-glide"><nav class="ncb-siding-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="ncb-siding-chapter" aria-labelledby="ncb-rail-cups"><h2 class="ncb-siding-legend" id="ncb-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="ncb-siding-chapter ncb-siding-infobox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="ncb-siding-ground"><button class="ncb-lightbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . ncb_icon('moon') . ncb_icon('sun')
        . '<span class="ncb-lightbtn-dark">Giao diện tối</span><span class="ncb-lightbtn-light">Giao diện sáng</span></button><span class="ncb-siding-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="ncb-underlay" data-drawer-close aria-hidden="true"></div>';
}

function ncb_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (ncb_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? ncb_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="ncb-ground-stackcol" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function ncb_shell_social(): string
{
    $html = '';
    foreach (ncb_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="ncb-ground-sociallinks">' . $html . '</p>' : '';
}

function ncb_shell_foot_bottom(): string
{
    return '<div class="ncb-ground-bottom"><p class="ncb-ground-writing">© ' . esc_html(ncb_today('Y') . ' ' . ncb_brand() . '. ' . ncb_design('footer_note')) . '</p>'
        . '<nav class="ncb-ground-rules" aria-label="Chính sách">' . ncb_menu_links('legal') . '</nav>'
        . '<a class="ncb-ground-higher" href="#main" aria-label="Lên đầu trang">' . ncb_icon('up') . '</a></div>';
}

function ncb_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = ncb_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(ncb_url($key)) . '" class="' . trim(($key === 'stream' ? 'ncb-so-live' : '') . ($on ? ' ncb-so-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . ncb_icon(NCB_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="ncb-dockbar" aria-label="Lối tắt">' . $html . '<button type="button" class="ncb-choices-switchbtn" aria-controls="ncb-siding" aria-expanded="false">' . ncb_icon('menu') . '<span>Menu</span></button></nav>';
}
