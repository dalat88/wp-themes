<?php
defined('ABSPATH') || exit;

function tsk_shell_toggle(): string
{
    return '<button class="tsk-roundbtn tsk-navlist-togglebox" type="button" aria-controls="tsk-margins" aria-expanded="false" aria-label="Mở menu">' . tsk_icon('menu') . '</button>';
}

function tsk_shell_find(): string
{
    return '<form class="tsk-discover" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . tsk_icon('search')
        . '<label class="screen-reader-text" for="tsk-q">Tìm kiếm</label>'
        . '<input id="tsk-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="tsk-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="tsk-relatedbox" id="tsk-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function tsk_shell_tools(): string
{
    $html = '<button class="tsk-roundbtn tsk-summit-modality" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . tsk_icon('moon') . tsk_icon('sun') . '</button>';
    return '<div class="tsk-summit-kit">' . $html . tsk_member_button() . '</div>';
}

function tsk_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' tsk-as-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (tsk_menu('main') as $item) {
        $main .= $link($item, 'tsk-margins-anchor') . tsk_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (tsk_menu_view($item['url']) === 'stream' ? '<i class="tsk-bullet" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'tsk-margins-anchor tsk-margins-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (tsk_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (tsk_featured() as $id => $l) {
        $cups .= '<a class="tsk-margins-cup' . ($here === $id ? ' tsk-as-current' : '') . '" href="' . esc_url(tsk_league_url($l)) . '"><span class="tsk-margins-teamlogo">' . tsk_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = tsk_menu_links('top');
    return '<aside class="tsk-margins" id="tsk-margins" aria-label="Điều hướng"><div class="tsk-margins-crown">' . tsk_logo('tsk-margins-emblem')
        . '<button class="tsk-roundbtn tsk-margins-closing" type="button" data-drawer-close aria-label="Đóng menu">' . tsk_icon('close') . '</button></div>'
        . '<div class="tsk-margins-glide"><nav class="tsk-margins-pilot" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="tsk-margins-section" aria-labelledby="tsk-rail-cups"><h2 class="tsk-margins-namebox" id="tsk-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="tsk-margins-section tsk-margins-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="tsk-margins-floor"><button class="tsk-themebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . tsk_icon('moon') . tsk_icon('sun')
        . '<span class="tsk-themebtn-dark">Giao diện tối</span><span class="tsk-themebtn-light">Giao diện sáng</span></button><span class="tsk-margins-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="tsk-underlay" data-drawer-close aria-hidden="true"></div>';
}

function tsk_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (tsk_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? tsk_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="tsk-floor-stackcol" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function tsk_shell_social(): string
{
    $html = '';
    foreach (tsk_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="tsk-floor-sharebar">' . $html . '</p>' : '';
}

function tsk_shell_foot_bottom(): string
{
    return '<div class="tsk-floor-bottom"><p class="tsk-floor-passage">© ' . esc_html(tsk_today('Y') . ' ' . tsk_brand() . '. ' . tsk_design('footer_note')) . '</p>'
        . '<nav class="tsk-floor-lawbox" aria-label="Chính sách">' . tsk_menu_links('legal') . '</nav>'
        . '<a class="tsk-floor-grow" href="#main" aria-label="Lên đầu trang">' . tsk_icon('up') . '</a></div>';
}

function tsk_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = tsk_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(tsk_url($key)) . '" class="' . trim(($key === 'stream' ? 'tsk-as-live' : '') . ($on ? ' tsk-as-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . tsk_icon(TSK_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="tsk-mobilebar" aria-label="Lối tắt">' . $html . '<button type="button" class="tsk-navlist-togglebox" aria-controls="tsk-margins" aria-expanded="false">' . tsk_icon('menu') . '<span>Menu</span></button></nav>';
}
