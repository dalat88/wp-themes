<?php
defined('ABSPATH') || exit;

function gom_shell_toggle(): string
{
    return '<button class="gom-glyphbtn gom-menubox-togglebox" type="button" aria-controls="gom-strip" aria-expanded="false" aria-label="Mở menu">' . gom_icon('menu') . '</button>';
}

function gom_shell_find(): string
{
    return '<form class="gom-searchbox" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . gom_icon('search')
        . '<label class="screen-reader-text" for="gom-q">Tìm kiếm</label>'
        . '<input id="gom-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="gom-related" aria-expanded="false" data-suggest>'
        . '<div class="gom-related" id="gom-related" role="region" aria-live="polite" hidden></div></form>';
}

function gom_shell_tools(): string
{
    $html = '<button class="gom-glyphbtn gom-apex-setup" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . gom_icon('moon') . gom_icon('sun') . '</button>';
    return '<div class="gom-apex-utilities">' . $html . gom_member_button() . '</div>';
}

function gom_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' gom-as-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (gom_menu('main') as $item) {
        $main .= $link($item, 'gom-strip-ref') . gom_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (gom_menu_view($item['url']) === 'stream' ? '<i class="gom-pin" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'gom-strip-ref gom-strip-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (gom_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (gom_featured() as $id => $l) {
        $cups .= '<a class="gom-strip-cup' . ($here === $id ? ' gom-as-current' : '') . '" href="' . esc_url(gom_league_url($l)) . '"><span class="gom-strip-badge">' . gom_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = gom_menu_links('top');
    return '<aside class="gom-strip" id="gom-strip" aria-label="Điều hướng"><div class="gom-strip-caption">' . gom_logo('gom-strip-trademark')
        . '<button class="gom-glyphbtn gom-strip-exit" type="button" data-drawer-close aria-label="Đóng menu">' . gom_icon('close') . '</button></div>'
        . '<div class="gom-strip-roll"><nav class="gom-strip-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="gom-strip-partbox" aria-labelledby="gom-rail-cups"><h2 class="gom-strip-namebox" id="gom-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="gom-strip-partbox gom-strip-data" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="gom-strip-closing"><button class="gom-skinbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . gom_icon('moon') . gom_icon('sun')
        . '<span class="gom-skinbtn-dark">Giao diện tối</span><span class="gom-skinbtn-light">Giao diện sáng</span></button><span class="gom-strip-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="gom-underlay" data-drawer-close aria-hidden="true"></div>';
}

function gom_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (gom_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? gom_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="gom-closing-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function gom_shell_social(): string
{
    $html = '';
    foreach (gom_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="gom-closing-sharebar">' . $html . '</p>' : '';
}

function gom_shell_foot_bottom(): string
{
    return '<div class="gom-closing-bottom"><p class="gom-closing-wording">© ' . esc_html(gom_today('Y') . ' ' . gom_brand() . '. ' . gom_design('footer_note')) . '</p>'
        . '<nav class="gom-closing-terms" aria-label="Chính sách">' . gom_menu_links('legal') . '</nav>'
        . '<a class="gom-closing-grow" href="#main" aria-label="Lên đầu trang">' . gom_icon('up') . '</a></div>';
}

function gom_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = gom_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(gom_url($key)) . '" class="' . trim(($key === 'stream' ? 'gom-as-live' : '') . ($on ? ' gom-as-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . gom_icon(GOM_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="gom-mobilebar" aria-label="Lối tắt">' . $html . '<button type="button" class="gom-menubox-togglebox" aria-controls="gom-strip" aria-expanded="false">' . gom_icon('menu') . '<span>Menu</span></button></nav>';
}
