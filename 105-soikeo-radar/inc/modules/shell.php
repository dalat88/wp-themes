<?php
defined('ABSPATH') || exit;

function skra_shell_toggle(): string
{
    return '<button class="skra-glyphbtn skra-choices-turnbtn" type="button" aria-controls="skra-column" aria-expanded="false" aria-label="Mở menu">' . skra_icon('menu') . '</button>';
}

function skra_shell_find(): string
{
    return '<form class="skra-lookup" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . skra_icon('search')
        . '<label class="screen-reader-text" for="skra-q">Tìm kiếm</label>'
        . '<input id="skra-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="skra-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="skra-relatedbox" id="skra-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function skra_shell_tools(): string
{
    $html = '<button class="skra-glyphbtn skra-high-manner" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . skra_icon('moon') . skra_icon('sun') . '</button>';
    return '<div class="skra-high-toolkit">' . $html . skra_member_button() . '</div>';
}

function skra_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' skra-has-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (skra_menu('main') as $item) {
        $main .= $link($item, 'skra-column-jump') . skra_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (skra_menu_view($item['url']) === 'stream' ? '<i class="skra-spot" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'skra-column-jump skra-column-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (skra_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (skra_featured() as $id => $l) {
        $cups .= '<a class="skra-column-cup' . ($here === $id ? ' skra-has-current' : '') . '" href="' . esc_url(skra_league_url($l)) . '"><span class="skra-column-insignia">' . skra_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = skra_menu_links('top');
    return '<aside class="skra-column" id="skra-column" aria-label="Điều hướng"><div class="skra-column-upperbar">' . skra_logo('skra-column-crestmark')
        . '<button class="skra-glyphbtn skra-column-exit" type="button" data-drawer-close aria-label="Đóng menu">' . skra_icon('close') . '</button></div>'
        . '<div class="skra-column-roll"><nav class="skra-column-compass" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="skra-column-section" aria-labelledby="skra-rail-cups"><h2 class="skra-column-namebox" id="skra-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="skra-column-section skra-column-details" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="skra-column-base"><button class="skra-tonebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . skra_icon('moon') . skra_icon('sun')
        . '<span class="skra-tonebtn-dark">Giao diện tối</span><span class="skra-tonebtn-light">Giao diện sáng</span></button><span class="skra-column-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="skra-mask" data-drawer-close aria-hidden="true"></div>';
}

function skra_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (skra_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? skra_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="skra-base-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function skra_shell_social(): string
{
    $html = '';
    foreach (skra_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="skra-base-community">' . $html . '</p>' : '';
}

function skra_shell_foot_bottom(): string
{
    return '<div class="skra-base-bottom"><p class="skra-base-prose">© ' . esc_html(skra_today('Y') . ' ' . skra_brand() . '. ' . skra_design('footer_note')) . '</p>'
        . '<nav class="skra-base-terms" aria-label="Chính sách">' . skra_menu_links('legal') . '</nav>'
        . '<a class="skra-base-gain" href="#main" aria-label="Lên đầu trang">' . skra_icon('up') . '</a></div>';
}

function skra_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = skra_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(skra_url($key)) . '" class="' . trim(($key === 'stream' ? 'skra-has-live' : '') . ($on ? ' skra-has-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . skra_icon(SKRA_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="skra-bottomnav" aria-label="Lối tắt">' . $html . '<button type="button" class="skra-choices-turnbtn" aria-controls="skra-column" aria-expanded="false">' . skra_icon('menu') . '<span>Menu</span></button></nav>';
}
