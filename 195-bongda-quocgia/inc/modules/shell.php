<?php
defined('ABSPATH') || exit;

function bzqg_shell_bar(): string
{
    return '<div class="bzqg-plank"><div class="bzqg-plank-inner"><span class="bzqg-plank-dayone">' . esc_html(bzqg_date_label(bzqg_today())) . ' · GMT+7</span><nav class="bzqg-plank-jumps" aria-label="Liên kết nhanh">' . bzqg_menu_links('top') . '</nav></div></div>';
}

function bzqg_shell_leagues(): string
{
    $here = (int) (bzqg_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (bzqg_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(bzqg_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . bzqg_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="bzqg-cups" aria-label="Giải đấu hàng đầu"><div class="bzqg-cups-inner">' . $html . '</div></nav>';
}

function bzqg_shell_toggle(): string
{
    return '<button class="bzqg-glyphbtn bzqg-menulist-togglebox" type="button" aria-controls="bzqg-sidecol" aria-expanded="false" aria-label="Mở menu">' . bzqg_icon('menu') . '</button>';
}

function bzqg_shell_find(): string
{
    return '<form class="bzqg-search" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . bzqg_icon('search')
        . '<label class="screen-reader-text" for="bzqg-q">Tìm kiếm</label>'
        . '<input id="bzqg-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="bzqg-related" aria-expanded="false" data-suggest>'
        . '<div class="bzqg-related" id="bzqg-related" role="region" aria-live="polite" hidden></div></form>';
}

function bzqg_shell_tools(): string
{
    $html = '<button class="bzqg-glyphbtn bzqg-apex-method" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bzqg_icon('moon') . bzqg_icon('sun') . '</button>';
    return '<div class="bzqg-apex-kit">' . $html . bzqg_member_button() . '</div>';
}

function bzqg_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' bzqg-has-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (bzqg_menu('main') as $item) {
        $main .= $link($item, 'bzqg-sidecol-anchor') . bzqg_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (bzqg_menu_view($item['url']) === 'stream' ? '<i class="bzqg-bullet" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'bzqg-sidecol-anchor bzqg-sidecol-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (bzqg_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (bzqg_featured() as $id => $l) {
        $cups .= '<a class="bzqg-sidecol-cup' . ($here === $id ? ' bzqg-has-current' : '') . '" href="' . esc_url(bzqg_league_url($l)) . '"><span class="bzqg-sidecol-clubmark">' . bzqg_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = bzqg_menu_links('top');
    return '<aside class="bzqg-sidecol" id="bzqg-sidecol" aria-label="Điều hướng"><div class="bzqg-sidecol-topline">' . bzqg_logo('bzqg-sidecol-trademark')
        . '<button class="bzqg-glyphbtn bzqg-sidecol-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . bzqg_icon('close') . '</button></div>'
        . '<div class="bzqg-sidecol-overflow"><nav class="bzqg-sidecol-compass" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="bzqg-sidecol-sector" aria-labelledby="bzqg-rail-cups"><h2 class="bzqg-sidecol-titlebit" id="bzqg-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="bzqg-sidecol-sector bzqg-sidecol-summary" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="bzqg-sidecol-ending"><button class="bzqg-lampbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . bzqg_icon('moon') . bzqg_icon('sun')
        . '<span class="bzqg-lampbtn-dark">Giao diện tối</span><span class="bzqg-lampbtn-light">Giao diện sáng</span></button><span class="bzqg-sidecol-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="bzqg-mask" data-drawer-close aria-hidden="true"></div>';
}

function bzqg_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (bzqg_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? bzqg_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="bzqg-ending-pillar" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function bzqg_shell_social(): string
{
    $html = '';
    foreach (bzqg_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="bzqg-ending-sharebar">' . $html . '</p>' : '';
}

function bzqg_shell_foot_bottom(): string
{
    return '<div class="bzqg-ending-bottom"><p class="bzqg-ending-passage">© ' . esc_html(bzqg_today('Y') . ' ' . bzqg_brand() . '. ' . bzqg_design('footer_note')) . '</p>'
        . '<nav class="bzqg-ending-policy" aria-label="Chính sách">' . bzqg_menu_links('legal') . '</nav>'
        . '<a class="bzqg-ending-gain" href="#main" aria-label="Lên đầu trang">' . bzqg_icon('up') . '</a></div>';
}

function bzqg_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = bzqg_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(bzqg_url($key)) . '" class="' . trim(($key === 'stream' ? 'bzqg-has-live' : '') . ($on ? ' bzqg-has-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . bzqg_icon(BZQG_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="bzqg-dockbar" aria-label="Lối tắt">' . $html . '<button type="button" class="bzqg-menulist-togglebox" aria-controls="bzqg-sidecol" aria-expanded="false">' . bzqg_icon('menu') . '<span>Menu</span></button></nav>';
}
