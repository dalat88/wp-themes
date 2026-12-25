<?php
defined('ABSPATH') || exit;

function knli_shell_toggle(): string
{
    return '<button class="knli-glyphbtn knli-dropdown-switchbtn" type="button" aria-controls="knli-column" aria-expanded="false" aria-label="Mở menu">' . knli_icon('menu') . '</button>';
}

function knli_shell_find(): string
{
    return '<form class="knli-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . knli_icon('search')
        . '<label class="screen-reader-text" for="knli-q">Tìm kiếm</label>'
        . '<input id="knli-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="knli-recommend" aria-expanded="false" data-suggest>'
        . '<div class="knli-recommend" id="knli-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function knli_shell_tools(): string
{
    $html = '<button class="knli-glyphbtn knli-apex-kind" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knli_icon('moon') . knli_icon('sun') . '</button>';
    return '<div class="knli-apex-utilities">' . $html . knli_member_button() . '</div>';
}

function knli_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' knli-be-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (knli_menu('main') as $item) {
        $main .= $link($item, 'knli-column-ref') . knli_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (knli_menu_view($item['url']) === 'stream' ? '<i class="knli-point" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'knli-column-ref knli-column-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (knli_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (knli_featured() as $id => $l) {
        $cups .= '<a class="knli-column-cup' . ($here === $id ? ' knli-be-current' : '') . '" href="' . esc_url(knli_league_url($l)) . '"><span class="knli-column-clubmark">' . knli_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = knli_menu_links('top');
    return '<aside class="knli-column" id="knli-column" aria-label="Điều hướng"><div class="knli-column-lintel">' . knli_logo('knli-column-symbol')
        . '<button class="knli-glyphbtn knli-column-closing" type="button" data-drawer-close aria-label="Đóng menu">' . knli_icon('close') . '</button></div>'
        . '<div class="knli-column-glide"><nav class="knli-column-pilot" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="knli-column-chapter" aria-labelledby="knli-rail-cups"><h2 class="knli-column-caption" id="knli-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="knli-column-chapter knli-column-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="knli-column-tailend"><button class="knli-tonebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knli_icon('moon') . knli_icon('sun')
        . '<span class="knli-tonebtn-dark">Giao diện tối</span><span class="knli-tonebtn-light">Giao diện sáng</span></button><span class="knli-column-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="knli-screenlayer" data-drawer-close aria-hidden="true"></div>';
}

function knli_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (knli_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? knli_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="knli-tailend-pillar" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function knli_shell_social(): string
{
    $html = '';
    foreach (knli_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="knli-tailend-share">' . $html . '</p>' : '';
}

function knli_shell_foot_bottom(): string
{
    return '<div class="knli-tailend-bottom"><p class="knli-tailend-prose">© ' . esc_html(knli_today('Y') . ' ' . knli_brand() . '. ' . knli_design('footer_note')) . '</p>'
        . '<nav class="knli-tailend-notices" aria-label="Chính sách">' . knli_menu_links('legal') . '</nav>'
        . '<a class="knli-tailend-grow" href="#main" aria-label="Lên đầu trang">' . knli_icon('up') . '</a></div>';
}

function knli_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = knli_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(knli_url($key)) . '" class="' . trim(($key === 'stream' ? 'knli-be-live' : '') . ($on ? ' knli-be-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . knli_icon(KNLI_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="knli-bottomnav" aria-label="Lối tắt">' . $html . '<button type="button" class="knli-dropdown-switchbtn" aria-controls="knli-column" aria-expanded="false">' . knli_icon('menu') . '<span>Menu</span></button></nav>';
}
