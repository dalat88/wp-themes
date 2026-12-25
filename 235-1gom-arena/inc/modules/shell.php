<?php
defined('ABSPATH') || exit;

function goar_shell_toggle(): string
{
    return '<button class="goar-roundbtn goar-navlist-flipbtn" type="button" aria-controls="goar-gutter" aria-expanded="false" aria-label="Mở menu">' . goar_icon('menu') . '</button>';
}

function goar_shell_find(): string
{
    return '<form class="goar-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . goar_icon('search')
        . '<label class="screen-reader-text" for="goar-q">Tìm kiếm</label>'
        . '<input id="goar-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="goar-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="goar-relatedbox" id="goar-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function goar_shell_tools(): string
{
    $html = '<button class="goar-roundbtn goar-summit-modality" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . goar_icon('moon') . goar_icon('sun') . '</button>';
    return '<div class="goar-summit-helpers">' . $html . goar_member_button() . '</div>';
}

function goar_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' goar-at-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (goar_menu('main') as $item) {
        $main .= $link($item, 'goar-gutter-anchor') . goar_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (goar_menu_view($item['url']) === 'stream' ? '<i class="goar-spot" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'goar-gutter-anchor goar-gutter-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (goar_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (goar_featured() as $id => $l) {
        $cups .= '<a class="goar-gutter-cup' . ($here === $id ? ' goar-at-current' : '') . '" href="' . esc_url(goar_league_url($l)) . '"><span class="goar-gutter-shield">' . goar_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = goar_menu_links('top');
    return '<aside class="goar-gutter" id="goar-gutter" aria-label="Điều hướng"><div class="goar-gutter-capline">' . goar_logo('goar-gutter-emblem')
        . '<button class="goar-roundbtn goar-gutter-exit" type="button" data-drawer-close aria-label="Đóng menu">' . goar_icon('close') . '</button></div>'
        . '<div class="goar-gutter-scroller"><nav class="goar-gutter-compass" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="goar-gutter-section" aria-labelledby="goar-rail-cups"><h2 class="goar-gutter-titlebit" id="goar-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="goar-gutter-section goar-gutter-summary" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="goar-gutter-bedrock"><button class="goar-skinbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . goar_icon('moon') . goar_icon('sun')
        . '<span class="goar-skinbtn-dark">Giao diện tối</span><span class="goar-skinbtn-light">Giao diện sáng</span></button><span class="goar-gutter-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="goar-dimlayer" data-drawer-close aria-hidden="true"></div>';
}

function goar_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (goar_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? goar_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="goar-bedrock-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function goar_shell_social(): string
{
    $html = '';
    foreach (goar_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="goar-bedrock-community">' . $html . '</p>' : '';
}

function goar_shell_foot_bottom(): string
{
    return '<div class="goar-bedrock-bottom"><p class="goar-bedrock-wording">© ' . esc_html(goar_today('Y') . ' ' . goar_brand() . '. ' . goar_design('footer_note')) . '</p>'
        . '<nav class="goar-bedrock-lawbox" aria-label="Chính sách">' . goar_menu_links('legal') . '</nav>'
        . '<a class="goar-bedrock-ascend" href="#main" aria-label="Lên đầu trang">' . goar_icon('up') . '</a></div>';
}

function goar_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = goar_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(goar_url($key)) . '" class="' . trim(($key === 'stream' ? 'goar-at-live' : '') . ($on ? ' goar-at-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . goar_icon(GOAR_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="goar-bottombar" aria-label="Lối tắt">' . $html . '<button type="button" class="goar-navlist-flipbtn" aria-controls="goar-gutter" aria-expanded="false">' . goar_icon('menu') . '<span>Menu</span></button></nav>';
}
