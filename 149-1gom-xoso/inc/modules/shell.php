<?php
defined('ABSPATH') || exit;

function goxs_shell_toggle(): string
{
    return '<button class="goxs-iconbtn goxs-commands-togglebox" type="button" aria-controls="goxs-flank" aria-expanded="false" aria-label="Mở menu">' . goxs_icon('menu') . '</button>';
}

function goxs_shell_find(): string
{
    return '<form class="goxs-search" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . goxs_icon('search')
        . '<label class="screen-reader-text" for="goxs-q">Tìm kiếm</label>'
        . '<input id="goxs-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="goxs-recommend" aria-expanded="false" data-suggest>'
        . '<div class="goxs-recommend" id="goxs-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function goxs_shell_tools(): string
{
    $html = '<button class="goxs-iconbtn goxs-summit-modality" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . goxs_icon('moon') . goxs_icon('sun') . '</button>';
    return '<div class="goxs-summit-helpers">' . $html . goxs_member_button() . '</div>';
}

function goxs_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' goxs-at-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (goxs_menu('main') as $item) {
        $main .= $link($item, 'goxs-flank-anchor') . goxs_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (goxs_menu_view($item['url']) === 'stream' ? '<i class="goxs-bullet" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'goxs-flank-anchor goxs-flank-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (goxs_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (goxs_featured() as $id => $l) {
        $cups .= '<a class="goxs-flank-cup' . ($here === $id ? ' goxs-at-current' : '') . '" href="' . esc_url(goxs_league_url($l)) . '"><span class="goxs-flank-insignia">' . goxs_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = goxs_menu_links('top');
    return '<aside class="goxs-flank" id="goxs-flank" aria-label="Điều hướng"><div class="goxs-flank-masthead">' . goxs_logo('goxs-flank-symbol')
        . '<button class="goxs-iconbtn goxs-flank-dismiss" type="button" data-drawer-close aria-label="Đóng menu">' . goxs_icon('close') . '</button></div>'
        . '<div class="goxs-flank-swipe"><nav class="goxs-flank-compass" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="goxs-flank-section" aria-labelledby="goxs-rail-cups"><h2 class="goxs-flank-namebox" id="goxs-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="goxs-flank-section goxs-flank-infobox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="goxs-flank-closing"><button class="goxs-themebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . goxs_icon('moon') . goxs_icon('sun')
        . '<span class="goxs-themebtn-dark">Giao diện tối</span><span class="goxs-themebtn-light">Giao diện sáng</span></button><span class="goxs-flank-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="goxs-underlay" data-drawer-close aria-hidden="true"></div>';
}

function goxs_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (goxs_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? goxs_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="goxs-closing-column" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function goxs_shell_social(): string
{
    $html = '';
    foreach (goxs_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="goxs-closing-contacts">' . $html . '</p>' : '';
}

function goxs_shell_foot_bottom(): string
{
    return '<div class="goxs-closing-bottom"><p class="goxs-closing-wording">© ' . esc_html(goxs_today('Y') . ' ' . goxs_brand() . '. ' . goxs_design('footer_note')) . '</p>'
        . '<nav class="goxs-closing-terms" aria-label="Chính sách">' . goxs_menu_links('legal') . '</nav>'
        . '<a class="goxs-closing-grow" href="#main" aria-label="Lên đầu trang">' . goxs_icon('up') . '</a></div>';
}

function goxs_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = goxs_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(goxs_url($key)) . '" class="' . trim(($key === 'stream' ? 'goxs-at-live' : '') . ($on ? ' goxs-at-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . goxs_icon(GOXS_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="goxs-thumbbar" aria-label="Lối tắt">' . $html . '<button type="button" class="goxs-commands-togglebox" aria-controls="goxs-flank" aria-expanded="false">' . goxs_icon('menu') . '<span>Menu</span></button></nav>';
}
