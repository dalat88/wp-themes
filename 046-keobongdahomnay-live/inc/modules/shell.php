<?php
defined('ABSPATH') || exit;

function kbl_shell_toggle(): string
{
    return '<button class="kbl-iconbtn kbl-commands-switchbtn" type="button" aria-controls="kbl-margins" aria-expanded="false" aria-label="Mở menu">' . kbl_icon('menu') . '</button>';
}

function kbl_shell_find(): string
{
    return '<form class="kbl-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . kbl_icon('search')
        . '<label class="screen-reader-text" for="kbl-q">Tìm kiếm</label>'
        . '<input id="kbl-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="kbl-propose" aria-expanded="false" data-suggest>'
        . '<div class="kbl-propose" id="kbl-propose" role="region" aria-live="polite" hidden></div></form>';
}

function kbl_shell_tools(): string
{
    $html = '<button class="kbl-iconbtn kbl-apex-modality" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kbl_icon('moon') . kbl_icon('sun') . '</button>';
    return '<div class="kbl-apex-toolkit">' . $html . kbl_member_button() . '</div>';
}

function kbl_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' kbl-so-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (kbl_menu('main') as $item) {
        $main .= $link($item, 'kbl-margins-path') . kbl_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (kbl_menu_view($item['url']) === 'stream' ? '<i class="kbl-pin" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'kbl-margins-path kbl-margins-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (kbl_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (kbl_featured() as $id => $l) {
        $cups .= '<a class="kbl-margins-cup' . ($here === $id ? ' kbl-so-current' : '') . '" href="' . esc_url(kbl_league_url($l)) . '"><span class="kbl-margins-insignia">' . kbl_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = kbl_menu_links('top');
    return '<aside class="kbl-margins" id="kbl-margins" aria-label="Điều hướng"><div class="kbl-margins-heading">' . kbl_logo('kbl-margins-badge')
        . '<button class="kbl-iconbtn kbl-margins-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . kbl_icon('close') . '</button></div>'
        . '<div class="kbl-margins-swipe"><nav class="kbl-margins-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="kbl-margins-section" aria-labelledby="kbl-rail-cups"><h2 class="kbl-margins-tagtext" id="kbl-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="kbl-margins-section kbl-margins-data" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="kbl-margins-plinth"><button class="kbl-themebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kbl_icon('moon') . kbl_icon('sun')
        . '<span class="kbl-themebtn-dark">Giao diện tối</span><span class="kbl-themebtn-light">Giao diện sáng</span></button><span class="kbl-margins-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="kbl-dimlayer" data-drawer-close aria-hidden="true"></div>';
}

function kbl_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (kbl_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? kbl_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="kbl-plinth-column" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function kbl_shell_social(): string
{
    $html = '';
    foreach (kbl_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="kbl-plinth-community">' . $html . '</p>' : '';
}

function kbl_shell_foot_bottom(): string
{
    return '<div class="kbl-plinth-bottom"><p class="kbl-plinth-prose">© ' . esc_html(kbl_today('Y') . ' ' . kbl_brand() . '. ' . kbl_design('footer_note')) . '</p>'
        . '<nav class="kbl-plinth-policy" aria-label="Chính sách">' . kbl_menu_links('legal') . '</nav>'
        . '<a class="kbl-plinth-higher" href="#main" aria-label="Lên đầu trang">' . kbl_icon('up') . '</a></div>';
}

function kbl_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = kbl_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(kbl_url($key)) . '" class="' . trim(($key === 'stream' ? 'kbl-so-live' : '') . ($on ? ' kbl-so-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . kbl_icon(KBL_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="kbl-bottombar" aria-label="Lối tắt">' . $html . '<button type="button" class="kbl-commands-switchbtn" aria-controls="kbl-margins" aria-expanded="false">' . kbl_icon('menu') . '<span>Menu</span></button></nav>';
}
