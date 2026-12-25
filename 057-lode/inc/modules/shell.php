<?php
defined('ABSPATH') || exit;

function lde_shell_toggle(): string
{
    return '<button class="lde-tinybtn lde-navlist-switchbtn" type="button" aria-controls="lde-sidecol" aria-expanded="false" aria-label="Mở menu">' . lde_icon('menu') . '</button>';
}

function lde_shell_find(): string
{
    return '<form class="lde-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . lde_icon('search')
        . '<label class="screen-reader-text" for="lde-q">Tìm kiếm</label>'
        . '<input id="lde-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="lde-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="lde-relatedbox" id="lde-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function lde_shell_tools(): string
{
    $html = '<button class="lde-tinybtn lde-apex-setup" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . lde_icon('moon') . lde_icon('sun') . '</button>';
    return '<div class="lde-apex-gear">' . $html . lde_member_button() . '</div>';
}

function lde_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' lde-at-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (lde_menu('main') as $item) {
        $main .= $link($item, 'lde-sidecol-anchor') . lde_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (lde_menu_view($item['url']) === 'stream' ? '<i class="lde-point" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'lde-sidecol-anchor lde-sidecol-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (lde_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (lde_featured() as $id => $l) {
        $cups .= '<a class="lde-sidecol-cup' . ($here === $id ? ' lde-at-current' : '') . '" href="' . esc_url(lde_league_url($l)) . '"><span class="lde-sidecol-shield">' . lde_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = lde_menu_links('top');
    return '<aside class="lde-sidecol" id="lde-sidecol" aria-label="Điều hướng"><div class="lde-sidecol-capline">' . lde_logo('lde-sidecol-emblem')
        . '<button class="lde-tinybtn lde-sidecol-shut" type="button" data-drawer-close aria-label="Đóng menu">' . lde_icon('close') . '</button></div>'
        . '<div class="lde-sidecol-overflow"><nav class="lde-sidecol-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="lde-sidecol-partbox" aria-labelledby="lde-rail-cups"><h2 class="lde-sidecol-legend" id="lde-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="lde-sidecol-partbox lde-sidecol-summary" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="lde-sidecol-bedrock"><button class="lde-themebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . lde_icon('moon') . lde_icon('sun')
        . '<span class="lde-themebtn-dark">Giao diện tối</span><span class="lde-themebtn-light">Giao diện sáng</span></button><span class="lde-sidecol-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="lde-shadebox" data-drawer-close aria-hidden="true"></div>';
}

function lde_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (lde_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? lde_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="lde-bedrock-pillar" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function lde_shell_social(): string
{
    $html = '';
    foreach (lde_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="lde-bedrock-networks">' . $html . '</p>' : '';
}

function lde_shell_foot_bottom(): string
{
    return '<div class="lde-bedrock-bottom"><p class="lde-bedrock-content">© ' . esc_html(lde_today('Y') . ' ' . lde_brand() . '. ' . lde_design('footer_note')) . '</p>'
        . '<nav class="lde-bedrock-terms" aria-label="Chính sách">' . lde_menu_links('legal') . '</nav>'
        . '<a class="lde-bedrock-climb" href="#main" aria-label="Lên đầu trang">' . lde_icon('up') . '</a></div>';
}

function lde_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = lde_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(lde_url($key)) . '" class="' . trim(($key === 'stream' ? 'lde-at-live' : '') . ($on ? ' lde-at-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . lde_icon(LDE_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="lde-thumbbar" aria-label="Lối tắt">' . $html . '<button type="button" class="lde-navlist-switchbtn" aria-controls="lde-sidecol" aria-expanded="false">' . lde_icon('menu') . '<span>Menu</span></button></nav>';
}
