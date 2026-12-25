<?php
defined('ABSPATH') || exit;

function skkq_shell_toggle(): string
{
    return '<button class="skkq-glyphbtn skkq-commands-onoff" type="button" aria-controls="skkq-lateral" aria-expanded="false" aria-label="Mở menu">' . skkq_icon('menu') . '</button>';
}

function skkq_shell_find(): string
{
    return '<form class="skkq-search" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . skkq_icon('search')
        . '<label class="screen-reader-text" for="skkq-q">Tìm kiếm</label>'
        . '<input id="skkq-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="skkq-related" aria-expanded="false" data-suggest>'
        . '<div class="skkq-related" id="skkq-related" role="region" aria-live="polite" hidden></div></form>';
}

function skkq_shell_tools(): string
{
    $html = '<button class="skkq-glyphbtn skkq-summit-manner" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . skkq_icon('moon') . skkq_icon('sun') . '</button>';
    return '<div class="skkq-summit-toolkit">' . $html . skkq_member_button() . '</div>';
}

function skkq_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' skkq-so-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (skkq_menu('main') as $item) {
        $main .= $link($item, 'skkq-lateral-url') . skkq_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (skkq_menu_view($item['url']) === 'stream' ? '<i class="skkq-bullet" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'skkq-lateral-url skkq-lateral-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (skkq_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (skkq_featured() as $id => $l) {
        $cups .= '<a class="skkq-lateral-cup' . ($here === $id ? ' skkq-so-current' : '') . '" href="' . esc_url(skkq_league_url($l)) . '"><span class="skkq-lateral-clubmark">' . skkq_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = skkq_menu_links('top');
    return '<aside class="skkq-lateral" id="skkq-lateral" aria-label="Điều hướng"><div class="skkq-lateral-masthead">' . skkq_logo('skkq-lateral-crestmark')
        . '<button class="skkq-glyphbtn skkq-lateral-closing" type="button" data-drawer-close aria-label="Đóng menu">' . skkq_icon('close') . '</button></div>'
        . '<div class="skkq-lateral-overflow"><nav class="skkq-lateral-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="skkq-lateral-region" aria-labelledby="skkq-rail-cups"><h2 class="skkq-lateral-caption" id="skkq-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="skkq-lateral-region skkq-lateral-details" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="skkq-lateral-floor"><button class="skkq-tonebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . skkq_icon('moon') . skkq_icon('sun')
        . '<span class="skkq-tonebtn-dark">Giao diện tối</span><span class="skkq-tonebtn-light">Giao diện sáng</span></button><span class="skkq-lateral-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="skkq-mask" data-drawer-close aria-hidden="true"></div>';
}

function skkq_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (skkq_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? skkq_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="skkq-floor-stackcol" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function skkq_shell_social(): string
{
    $html = '';
    foreach (skkq_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="skkq-floor-sharebar">' . $html . '</p>' : '';
}

function skkq_shell_foot_bottom(): string
{
    return '<div class="skkq-floor-bottom"><p class="skkq-floor-passage">© ' . esc_html(skkq_today('Y') . ' ' . skkq_brand() . '. ' . skkq_design('footer_note')) . '</p>'
        . '<nav class="skkq-floor-lawful" aria-label="Chính sách">' . skkq_menu_links('legal') . '</nav>'
        . '<a class="skkq-floor-gain" href="#main" aria-label="Lên đầu trang">' . skkq_icon('up') . '</a></div>';
}

function skkq_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = skkq_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(skkq_url($key)) . '" class="' . trim(($key === 'stream' ? 'skkq-so-live' : '') . ($on ? ' skkq-so-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . skkq_icon(SKKQ_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="skkq-thumbbar" aria-label="Lối tắt">' . $html . '<button type="button" class="skkq-commands-onoff" aria-controls="skkq-lateral" aria-expanded="false">' . skkq_icon('menu') . '<span>Menu</span></button></nav>';
}
