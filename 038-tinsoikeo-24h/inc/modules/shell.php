<?php
defined('ABSPATH') || exit;

function tsh_shell_toggle(): string
{
    return '<button class="tsh-glyphbtn tsh-menubox-togglebox" type="button" aria-controls="tsh-bench" aria-expanded="false" aria-label="Mở menu">' . tsh_icon('menu') . '</button>';
}

function tsh_shell_find(): string
{
    return '<form class="tsh-discover" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . tsh_icon('search')
        . '<label class="screen-reader-text" for="tsh-q">Tìm kiếm</label>'
        . '<input id="tsh-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="tsh-recommend" aria-expanded="false" data-suggest>'
        . '<div class="tsh-recommend" id="tsh-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function tsh_shell_tools(): string
{
    $html = '<button class="tsh-glyphbtn tsh-apex-setup" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . tsh_icon('moon') . tsh_icon('sun') . '</button>';
    return '<div class="tsh-apex-toolkit">' . $html . tsh_member_button() . '</div>';
}

function tsh_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' tsh-at-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (tsh_menu('main') as $item) {
        $main .= $link($item, 'tsh-bench-jump') . tsh_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (tsh_menu_view($item['url']) === 'stream' ? '<i class="tsh-bullet" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'tsh-bench-jump tsh-bench-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (tsh_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (tsh_featured() as $id => $l) {
        $cups .= '<a class="tsh-bench-cup' . ($here === $id ? ' tsh-at-current' : '') . '" href="' . esc_url(tsh_league_url($l)) . '"><span class="tsh-bench-teamlogo">' . tsh_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = tsh_menu_links('top');
    return '<aside class="tsh-bench" id="tsh-bench" aria-label="Điều hướng"><div class="tsh-bench-titlebar">' . tsh_logo('tsh-bench-badge')
        . '<button class="tsh-glyphbtn tsh-bench-dismiss" type="button" data-drawer-close aria-label="Đóng menu">' . tsh_icon('close') . '</button></div>'
        . '<div class="tsh-bench-slider"><nav class="tsh-bench-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="tsh-bench-sector" aria-labelledby="tsh-rail-cups"><h2 class="tsh-bench-titlebit" id="tsh-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="tsh-bench-sector tsh-bench-facts" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="tsh-bench-floor"><button class="tsh-tonebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . tsh_icon('moon') . tsh_icon('sun')
        . '<span class="tsh-tonebtn-dark">Giao diện tối</span><span class="tsh-tonebtn-light">Giao diện sáng</span></button><span class="tsh-bench-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="tsh-screenlayer" data-drawer-close aria-hidden="true"></div>';
}

function tsh_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (tsh_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? tsh_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="tsh-floor-stackcol" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function tsh_shell_social(): string
{
    $html = '';
    foreach (tsh_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="tsh-floor-sociallinks">' . $html . '</p>' : '';
}

function tsh_shell_foot_bottom(): string
{
    return '<div class="tsh-floor-bottom"><p class="tsh-floor-content">© ' . esc_html(tsh_today('Y') . ' ' . tsh_brand() . '. ' . tsh_design('footer_note')) . '</p>'
        . '<nav class="tsh-floor-rules" aria-label="Chính sách">' . tsh_menu_links('legal') . '</nav>'
        . '<a class="tsh-floor-climb" href="#main" aria-label="Lên đầu trang">' . tsh_icon('up') . '</a></div>';
}

function tsh_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = tsh_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(tsh_url($key)) . '" class="' . trim(($key === 'stream' ? 'tsh-at-live' : '') . ($on ? ' tsh-at-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . tsh_icon(TSH_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="tsh-thumbbar" aria-label="Lối tắt">' . $html . '<button type="button" class="tsh-menubox-togglebox" aria-controls="tsh-bench" aria-expanded="false">' . tsh_icon('menu') . '<span>Menu</span></button></nav>';
}
