<?php
defined('ABSPATH') || exit;

function knkq_shell_toggle(): string
{
    return '<button class="knkq-roundbtn knkq-choices-togglebox" type="button" aria-controls="knkq-lateral" aria-expanded="false" aria-label="Mở menu">' . knkq_icon('menu') . '</button>';
}

function knkq_shell_find(): string
{
    return '<form class="knkq-lookup" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . knkq_icon('search')
        . '<label class="screen-reader-text" for="knkq-q">Tìm kiếm</label>'
        . '<input id="knkq-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="knkq-related" aria-expanded="false" data-suggest>'
        . '<div class="knkq-related" id="knkq-related" role="region" aria-live="polite" hidden></div></form>';
}

function knkq_shell_tools(): string
{
    $html = '<button class="knkq-roundbtn knkq-apex-style" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knkq_icon('moon') . knkq_icon('sun') . '</button>';
    return '<div class="knkq-apex-utilities">' . $html . knkq_member_button() . '</div>';
}

function knkq_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' knkq-by-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (knkq_menu('main') as $item) {
        $main .= $link($item, 'knkq-lateral-ref') . knkq_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (knkq_menu_view($item['url']) === 'stream' ? '<i class="knkq-bullet" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'knkq-lateral-ref knkq-lateral-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (knkq_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (knkq_featured() as $id => $l) {
        $cups .= '<a class="knkq-lateral-cup' . ($here === $id ? ' knkq-by-current' : '') . '" href="' . esc_url(knkq_league_url($l)) . '"><span class="knkq-lateral-shield">' . knkq_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = knkq_menu_links('top');
    return '<aside class="knkq-lateral" id="knkq-lateral" aria-label="Điều hướng"><div class="knkq-lateral-capline">' . knkq_logo('knkq-lateral-logotype')
        . '<button class="knkq-roundbtn knkq-lateral-closing" type="button" data-drawer-close aria-label="Đóng menu">' . knkq_icon('close') . '</button></div>'
        . '<div class="knkq-lateral-scroller"><nav class="knkq-lateral-pilot" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="knkq-lateral-region" aria-labelledby="knkq-rail-cups"><h2 class="knkq-lateral-lettering" id="knkq-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="knkq-lateral-region knkq-lateral-facts" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="knkq-lateral-base"><button class="knkq-daynight" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knkq_icon('moon') . knkq_icon('sun')
        . '<span class="knkq-daynight-dark">Giao diện tối</span><span class="knkq-daynight-light">Giao diện sáng</span></button><span class="knkq-lateral-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="knkq-dimlayer" data-drawer-close aria-hidden="true"></div>';
}

function knkq_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (knkq_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? knkq_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="knkq-base-colbox" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function knkq_shell_social(): string
{
    $html = '';
    foreach (knkq_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="knkq-base-sharebar">' . $html . '</p>' : '';
}

function knkq_shell_foot_bottom(): string
{
    return '<div class="knkq-base-bottom"><p class="knkq-base-passage">© ' . esc_html(knkq_today('Y') . ' ' . knkq_brand() . '. ' . knkq_design('footer_note')) . '</p>'
        . '<nav class="knkq-base-policy" aria-label="Chính sách">' . knkq_menu_links('legal') . '</nav>'
        . '<a class="knkq-base-grow" href="#main" aria-label="Lên đầu trang">' . knkq_icon('up') . '</a></div>';
}

function knkq_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = knkq_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(knkq_url($key)) . '" class="' . trim(($key === 'stream' ? 'knkq-by-live' : '') . ($on ? ' knkq-by-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . knkq_icon(KNKQ_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="knkq-thumbbar" aria-label="Lối tắt">' . $html . '<button type="button" class="knkq-choices-togglebox" aria-controls="knkq-lateral" aria-expanded="false">' . knkq_icon('menu') . '<span>Menu</span></button></nav>';
}
