<?php
defined('ABSPATH') || exit;

function tyl_shell_toggle(): string
{
    return '<button class="tyl-minibtn tyl-menubox-onoff" type="button" aria-controls="tyl-bench" aria-expanded="false" aria-label="Mở menu">' . tyl_icon('menu') . '</button>';
}

function tyl_shell_find(): string
{
    return '<form class="tyl-search" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . tyl_icon('search')
        . '<label class="screen-reader-text" for="tyl-q">Tìm kiếm</label>'
        . '<input id="tyl-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="tyl-propose" aria-expanded="false" data-suggest>'
        . '<div class="tyl-propose" id="tyl-propose" role="region" aria-live="polite" hidden></div></form>';
}

function tyl_shell_tools(): string
{
    $html = '<button class="tyl-minibtn tyl-high-manner" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . tyl_icon('moon') . tyl_icon('sun') . '</button>';
    return '<div class="tyl-high-kit">' . $html . tyl_member_button() . '</div>';
}

function tyl_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' tyl-st-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (tyl_menu('main') as $item) {
        $main .= $link($item, 'tyl-bench-path') . tyl_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (tyl_menu_view($item['url']) === 'stream' ? '<i class="tyl-pin" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'tyl-bench-path tyl-bench-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (tyl_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (tyl_featured() as $id => $l) {
        $cups .= '<a class="tyl-bench-cup' . ($here === $id ? ' tyl-st-current' : '') . '" href="' . esc_url(tyl_league_url($l)) . '"><span class="tyl-bench-teamlogo">' . tyl_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = tyl_menu_links('top');
    return '<aside class="tyl-bench" id="tyl-bench" aria-label="Điều hướng"><div class="tyl-bench-capline">' . tyl_logo('tyl-bench-badge')
        . '<button class="tyl-minibtn tyl-bench-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . tyl_icon('close') . '</button></div>'
        . '<div class="tyl-bench-slider"><nav class="tyl-bench-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="tyl-bench-chapter" aria-labelledby="tyl-rail-cups"><h2 class="tyl-bench-titlebit" id="tyl-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="tyl-bench-chapter tyl-bench-infobox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="tyl-bench-plinth"><button class="tyl-tonebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . tyl_icon('moon') . tyl_icon('sun')
        . '<span class="tyl-tonebtn-dark">Giao diện tối</span><span class="tyl-tonebtn-light">Giao diện sáng</span></button><span class="tyl-bench-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="tyl-mask" data-drawer-close aria-hidden="true"></div>';
}

function tyl_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (tyl_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? tyl_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="tyl-plinth-stackcol" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function tyl_shell_social(): string
{
    $html = '';
    foreach (tyl_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="tyl-plinth-contacts">' . $html . '</p>' : '';
}

function tyl_shell_foot_bottom(): string
{
    return '<div class="tyl-plinth-bottom"><p class="tyl-plinth-prose">© ' . esc_html(tyl_today('Y') . ' ' . tyl_brand() . '. ' . tyl_design('footer_note')) . '</p>'
        . '<nav class="tyl-plinth-lawbox" aria-label="Chính sách">' . tyl_menu_links('legal') . '</nav>'
        . '<a class="tyl-plinth-ascend" href="#main" aria-label="Lên đầu trang">' . tyl_icon('up') . '</a></div>';
}

function tyl_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = tyl_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(tyl_url($key)) . '" class="' . trim(($key === 'stream' ? 'tyl-st-live' : '') . ($on ? ' tyl-st-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . tyl_icon(TYL_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="tyl-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="tyl-menubox-onoff" aria-controls="tyl-bench" aria-expanded="false">' . tyl_icon('menu') . '<span>Menu</span></button></nav>';
}
