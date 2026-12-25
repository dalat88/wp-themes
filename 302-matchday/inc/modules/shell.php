<?php
defined('ABSPATH') || exit;

function md_shell_bar(): string
{
    return '<div class="md-beam"><div class="md-beam-inbox"><span class="md-beam-thisday">' . esc_html(md_date_label(md_today())) . ' · GMT+7</span><nav class="md-beam-refs" aria-label="Liên kết nhanh">' . md_menu_links('top') . '</nav></div></div>';
}

function md_shell_toggle(): string
{
    return '<button class="md-glyphbtn md-menulist-swapbtn" type="button" aria-controls="md-balcony" aria-expanded="false" aria-label="Mở menu">' . md_icon('menu') . '</button>';
}

function md_shell_find(): string
{
    return '<form class="md-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . md_icon('search')
        . '<label class="screen-reader-text" for="md-q">Tìm kiếm</label>'
        . '<input id="md-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="md-propose" aria-expanded="false" data-suggest>'
        . '<div class="md-propose" id="md-propose" role="region" aria-live="polite" hidden></div></form>';
}

function md_shell_tools(): string
{
    $html = '<button class="md-glyphbtn md-high-modality" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . md_icon('moon') . md_icon('sun') . '</button>';
    return '<div class="md-high-gear">' . $html . md_member_button() . '</div>';
}

function md_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' md-at-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (md_menu('main') as $item) {
        $main .= $link($item, 'md-balcony-url') . md_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (md_menu_view($item['url']) === 'stream' ? '<i class="md-spot" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'md-balcony-url md-balcony-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (md_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (md_featured() as $id => $l) {
        $cups .= '<a class="md-balcony-cup' . ($here === $id ? ' md-at-current' : '') . '" href="' . esc_url(md_league_url($l)) . '"><span class="md-balcony-badge">' . md_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = md_menu_links('top');
    return '<aside class="md-balcony" id="md-balcony" aria-label="Điều hướng"><div class="md-balcony-masthead">' . md_logo('md-balcony-logotype')
        . '<button class="md-glyphbtn md-balcony-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . md_icon('close') . '</button></div>'
        . '<div class="md-balcony-scroller"><nav class="md-balcony-pilot" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="md-balcony-region" aria-labelledby="md-rail-cups"><h2 class="md-balcony-caption" id="md-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="md-balcony-region md-balcony-infobox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="md-balcony-underside"><button class="md-tonebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . md_icon('moon') . md_icon('sun')
        . '<span class="md-tonebtn-dark">Giao diện tối</span><span class="md-tonebtn-light">Giao diện sáng</span></button><span class="md-balcony-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="md-underlay" data-drawer-close aria-hidden="true"></div>';
}

function md_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (md_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? md_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="md-underside-stackcol" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function md_shell_social(): string
{
    $html = '';
    foreach (md_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="md-underside-sociallinks">' . $html . '</p>' : '';
}

function md_shell_foot_bottom(): string
{
    return '<div class="md-underside-bottom"><p class="md-underside-content">© ' . esc_html(md_today('Y') . ' ' . md_brand() . '. ' . md_design('footer_note')) . '</p>'
        . '<nav class="md-underside-policy" aria-label="Chính sách">' . md_menu_links('legal') . '</nav>'
        . '<a class="md-underside-climb" href="#main" aria-label="Lên đầu trang">' . md_icon('up') . '</a></div>';
}

function md_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = md_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(md_url($key)) . '" class="' . trim(($key === 'stream' ? 'md-at-live' : '') . ($on ? ' md-at-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . md_icon(MD_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="md-bottombar" aria-label="Lối tắt">' . $html . '<button type="button" class="md-menulist-swapbtn" aria-controls="md-balcony" aria-expanded="false">' . md_icon('menu') . '<span>Menu</span></button></nav>';
}
