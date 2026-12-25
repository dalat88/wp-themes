<?php
defined('ABSPATH') || exit;

function tnu_shell_toggle(): string
{
    return '<button class="tnu-minibtn tnu-choices-onoff" type="button" aria-controls="tnu-siding" aria-expanded="false" aria-label="Mở menu">' . tnu_icon('menu') . '</button>';
}

function tnu_shell_find(): string
{
    return '<form class="tnu-discover" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . tnu_icon('search')
        . '<label class="screen-reader-text" for="tnu-q">Tìm kiếm</label>'
        . '<input id="tnu-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="tnu-related" aria-expanded="false" data-suggest>'
        . '<div class="tnu-related" id="tnu-related" role="region" aria-live="polite" hidden></div></form>';
}

function tnu_shell_tools(): string
{
    $html = '<button class="tnu-minibtn tnu-apex-modality" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . tnu_icon('moon') . tnu_icon('sun') . '</button>';
    return '<div class="tnu-apex-gear">' . $html . tnu_member_button() . '</div>';
}

function tnu_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' tnu-as-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (tnu_menu('main') as $item) {
        $main .= $link($item, 'tnu-siding-hyperlink') . tnu_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (tnu_menu_view($item['url']) === 'stream' ? '<i class="tnu-spot" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'tnu-siding-hyperlink tnu-siding-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (tnu_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (tnu_featured() as $id => $l) {
        $cups .= '<a class="tnu-siding-cup' . ($here === $id ? ' tnu-as-current' : '') . '" href="' . esc_url(tnu_league_url($l)) . '"><span class="tnu-siding-badge">' . tnu_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = tnu_menu_links('top');
    return '<aside class="tnu-siding" id="tnu-siding" aria-label="Điều hướng"><div class="tnu-siding-toprow">' . tnu_logo('tnu-siding-logotype')
        . '<button class="tnu-minibtn tnu-siding-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . tnu_icon('close') . '</button></div>'
        . '<div class="tnu-siding-scroller"><nav class="tnu-siding-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="tnu-siding-partbox" aria-labelledby="tnu-rail-cups"><h2 class="tnu-siding-legend" id="tnu-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="tnu-siding-partbox tnu-siding-data" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="tnu-siding-bottomline"><button class="tnu-lightbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . tnu_icon('moon') . tnu_icon('sun')
        . '<span class="tnu-lightbtn-dark">Giao diện tối</span><span class="tnu-lightbtn-light">Giao diện sáng</span></button><span class="tnu-siding-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="tnu-dimlayer" data-drawer-close aria-hidden="true"></div>';
}

function tnu_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (tnu_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? tnu_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="tnu-bottomline-colbox" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function tnu_shell_social(): string
{
    $html = '';
    foreach (tnu_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="tnu-bottomline-sharebar">' . $html . '</p>' : '';
}

function tnu_shell_foot_bottom(): string
{
    return '<div class="tnu-bottomline-bottom"><p class="tnu-bottomline-passage">© ' . esc_html(tnu_today('Y') . ' ' . tnu_brand() . '. ' . tnu_design('footer_note')) . '</p>'
        . '<nav class="tnu-bottomline-terms" aria-label="Chính sách">' . tnu_menu_links('legal') . '</nav>'
        . '<a class="tnu-bottomline-higher" href="#main" aria-label="Lên đầu trang">' . tnu_icon('up') . '</a></div>';
}

function tnu_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = tnu_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(tnu_url($key)) . '" class="' . trim(($key === 'stream' ? 'tnu-as-live' : '') . ($on ? ' tnu-as-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . tnu_icon(TNU_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="tnu-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="tnu-choices-onoff" aria-controls="tnu-siding" aria-expanded="false">' . tnu_icon('menu') . '<span>Menu</span></button></nav>';
}
