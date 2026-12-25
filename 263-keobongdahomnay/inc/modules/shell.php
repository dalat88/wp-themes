<?php
defined('ABSPATH') || exit;

function kbh_shell_toggle(): string
{
    return '<button class="kbh-signbtn kbh-navlist-onoff" type="button" aria-controls="kbh-lateral" aria-expanded="false" aria-label="Mở menu">' . kbh_icon('menu') . '</button>';
}

function kbh_shell_find(): string
{
    return '<form class="kbh-search" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . kbh_icon('search')
        . '<label class="screen-reader-text" for="kbh-q">Tìm kiếm</label>'
        . '<input id="kbh-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="kbh-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="kbh-relatedbox" id="kbh-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function kbh_shell_tools(): string
{
    $html = '<button class="kbh-signbtn kbh-apex-method" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kbh_icon('moon') . kbh_icon('sun') . '</button>';
    return '<div class="kbh-apex-utilities">' . $html . kbh_member_button() . '</div>';
}

function kbh_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' kbh-by-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (kbh_menu('main') as $item) {
        $main .= $link($item, 'kbh-lateral-hyperlink') . kbh_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (kbh_menu_view($item['url']) === 'stream' ? '<i class="kbh-spot" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'kbh-lateral-hyperlink kbh-lateral-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (kbh_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (kbh_featured() as $id => $l) {
        $cups .= '<a class="kbh-lateral-cup' . ($here === $id ? ' kbh-by-current' : '') . '" href="' . esc_url(kbh_league_url($l)) . '"><span class="kbh-lateral-shield">' . kbh_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = kbh_menu_links('top');
    return '<aside class="kbh-lateral" id="kbh-lateral" aria-label="Điều hướng"><div class="kbh-lateral-caption">' . kbh_logo('kbh-lateral-badge')
        . '<button class="kbh-signbtn kbh-lateral-shut" type="button" data-drawer-close aria-label="Đóng menu">' . kbh_icon('close') . '</button></div>'
        . '<div class="kbh-lateral-slider"><nav class="kbh-lateral-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="kbh-lateral-sector" aria-labelledby="kbh-rail-cups"><h2 class="kbh-lateral-tagtext" id="kbh-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="kbh-lateral-sector kbh-lateral-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="kbh-lateral-bedrock"><button class="kbh-skinbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kbh_icon('moon') . kbh_icon('sun')
        . '<span class="kbh-skinbtn-dark">Giao diện tối</span><span class="kbh-skinbtn-light">Giao diện sáng</span></button><span class="kbh-lateral-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="kbh-dimlayer" data-drawer-close aria-hidden="true"></div>';
}

function kbh_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (kbh_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? kbh_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="kbh-bedrock-stackcol" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function kbh_shell_social(): string
{
    $html = '';
    foreach (kbh_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="kbh-bedrock-share">' . $html . '</p>' : '';
}

function kbh_shell_foot_bottom(): string
{
    return '<div class="kbh-bedrock-bottom"><p class="kbh-bedrock-passage">© ' . esc_html(kbh_today('Y') . ' ' . kbh_brand() . '. ' . kbh_design('footer_note')) . '</p>'
        . '<nav class="kbh-bedrock-lawful" aria-label="Chính sách">' . kbh_menu_links('legal') . '</nav>'
        . '<a class="kbh-bedrock-rise" href="#main" aria-label="Lên đầu trang">' . kbh_icon('up') . '</a></div>';
}

function kbh_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = kbh_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(kbh_url($key)) . '" class="' . trim(($key === 'stream' ? 'kbh-by-live' : '') . ($on ? ' kbh-by-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . kbh_icon(KBH_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="kbh-thumbbar" aria-label="Lối tắt">' . $html . '<button type="button" class="kbh-navlist-onoff" aria-controls="kbh-lateral" aria-expanded="false">' . kbh_icon('menu') . '<span>Menu</span></button></nav>';
}
