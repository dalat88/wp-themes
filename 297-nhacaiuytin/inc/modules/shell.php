<?php
defined('ABSPATH') || exit;

function ncu_shell_toggle(): string
{
    return '<button class="ncu-signbtn ncu-navlist-togglebox" type="button" aria-controls="ncu-gutter" aria-expanded="false" aria-label="Mở menu">' . ncu_icon('menu') . '</button>';
}

function ncu_shell_find(): string
{
    return '<form class="ncu-search" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . ncu_icon('search')
        . '<label class="screen-reader-text" for="ncu-q">Tìm kiếm</label>'
        . '<input id="ncu-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="ncu-recommend" aria-expanded="false" data-suggest>'
        . '<div class="ncu-recommend" id="ncu-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function ncu_shell_tools(): string
{
    $html = '<button class="ncu-signbtn ncu-high-setup" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . ncu_icon('moon') . ncu_icon('sun') . '</button>';
    return '<div class="ncu-high-gear">' . $html . ncu_member_button() . '</div>';
}

function ncu_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' ncu-at-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (ncu_menu('main') as $item) {
        $main .= $link($item, 'ncu-gutter-hyperlink') . ncu_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (ncu_menu_view($item['url']) === 'stream' ? '<i class="ncu-spot" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'ncu-gutter-hyperlink ncu-gutter-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (ncu_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (ncu_featured() as $id => $l) {
        $cups .= '<a class="ncu-gutter-cup' . ($here === $id ? ' ncu-at-current' : '') . '" href="' . esc_url(ncu_league_url($l)) . '"><span class="ncu-gutter-coat">' . ncu_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = ncu_menu_links('top');
    return '<aside class="ncu-gutter" id="ncu-gutter" aria-label="Điều hướng"><div class="ncu-gutter-crown">' . ncu_logo('ncu-gutter-logotype')
        . '<button class="ncu-signbtn ncu-gutter-exit" type="button" data-drawer-close aria-label="Đóng menu">' . ncu_icon('close') . '</button></div>'
        . '<div class="ncu-gutter-overflow"><nav class="ncu-gutter-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="ncu-gutter-section" aria-labelledby="ncu-rail-cups"><h2 class="ncu-gutter-tagtext" id="ncu-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="ncu-gutter-section ncu-gutter-facts" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="ncu-gutter-bedrock"><button class="ncu-lampbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . ncu_icon('moon') . ncu_icon('sun')
        . '<span class="ncu-lampbtn-dark">Giao diện tối</span><span class="ncu-lampbtn-light">Giao diện sáng</span></button><span class="ncu-gutter-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="ncu-screenlayer" data-drawer-close aria-hidden="true"></div>';
}

function ncu_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (ncu_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? ncu_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="ncu-bedrock-column" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function ncu_shell_social(): string
{
    $html = '';
    foreach (ncu_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="ncu-bedrock-sharebar">' . $html . '</p>' : '';
}

function ncu_shell_foot_bottom(): string
{
    return '<div class="ncu-bedrock-bottom"><p class="ncu-bedrock-wording">© ' . esc_html(ncu_today('Y') . ' ' . ncu_brand() . '. ' . ncu_design('footer_note')) . '</p>'
        . '<nav class="ncu-bedrock-lawful" aria-label="Chính sách">' . ncu_menu_links('legal') . '</nav>'
        . '<a class="ncu-bedrock-climb" href="#main" aria-label="Lên đầu trang">' . ncu_icon('up') . '</a></div>';
}

function ncu_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = ncu_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(ncu_url($key)) . '" class="' . trim(($key === 'stream' ? 'ncu-at-live' : '') . ($on ? ' ncu-at-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . ncu_icon(NCU_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="ncu-thumbbar" aria-label="Lối tắt">' . $html . '<button type="button" class="ncu-navlist-togglebox" aria-controls="ncu-gutter" aria-expanded="false">' . ncu_icon('menu') . '<span>Menu</span></button></nav>';
}
