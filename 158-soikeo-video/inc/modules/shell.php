<?php
defined('ABSPATH') || exit;

function skvd_shell_toggle(): string
{
    return '<button class="skvd-iconbtn skvd-menulist-switchbtn" type="button" aria-controls="skvd-strip" aria-expanded="false" aria-label="Mở menu">' . skvd_icon('menu') . '</button>';
}

function skvd_shell_find(): string
{
    return '<form class="skvd-searchbox" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . skvd_icon('search')
        . '<label class="screen-reader-text" for="skvd-q">Tìm kiếm</label>'
        . '<input id="skvd-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="skvd-related" aria-expanded="false" data-suggest>'
        . '<div class="skvd-related" id="skvd-related" role="region" aria-live="polite" hidden></div></form>';
}

function skvd_shell_tools(): string
{
    $html = '<button class="skvd-iconbtn skvd-upper-setup" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . skvd_icon('moon') . skvd_icon('sun') . '</button>';
    return '<div class="skvd-upper-kit">' . $html . skvd_member_button() . '</div>';
}

function skvd_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' skvd-so-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (skvd_menu('main') as $item) {
        $main .= $link($item, 'skvd-strip-hyperlink') . skvd_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (skvd_menu_view($item['url']) === 'stream' ? '<i class="skvd-pin" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'skvd-strip-hyperlink skvd-strip-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (skvd_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (skvd_featured() as $id => $l) {
        $cups .= '<a class="skvd-strip-cup' . ($here === $id ? ' skvd-so-current' : '') . '" href="' . esc_url(skvd_league_url($l)) . '"><span class="skvd-strip-clubmark">' . skvd_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = skvd_menu_links('top');
    return '<aside class="skvd-strip" id="skvd-strip" aria-label="Điều hướng"><div class="skvd-strip-crown">' . skvd_logo('skvd-strip-badge')
        . '<button class="skvd-iconbtn skvd-strip-closing" type="button" data-drawer-close aria-label="Đóng menu">' . skvd_icon('close') . '</button></div>'
        . '<div class="skvd-strip-roll"><nav class="skvd-strip-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="skvd-strip-region" aria-labelledby="skvd-rail-cups"><h2 class="skvd-strip-lettering" id="skvd-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="skvd-strip-region skvd-strip-data" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="skvd-strip-basement"><button class="skvd-themebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . skvd_icon('moon') . skvd_icon('sun')
        . '<span class="skvd-themebtn-dark">Giao diện tối</span><span class="skvd-themebtn-light">Giao diện sáng</span></button><span class="skvd-strip-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="skvd-shadebox" data-drawer-close aria-hidden="true"></div>';
}

function skvd_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (skvd_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? skvd_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="skvd-basement-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function skvd_shell_social(): string
{
    $html = '';
    foreach (skvd_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="skvd-basement-community">' . $html . '</p>' : '';
}

function skvd_shell_foot_bottom(): string
{
    return '<div class="skvd-basement-bottom"><p class="skvd-basement-prose">© ' . esc_html(skvd_today('Y') . ' ' . skvd_brand() . '. ' . skvd_design('footer_note')) . '</p>'
        . '<nav class="skvd-basement-notices" aria-label="Chính sách">' . skvd_menu_links('legal') . '</nav>'
        . '<a class="skvd-basement-grow" href="#main" aria-label="Lên đầu trang">' . skvd_icon('up') . '</a></div>';
}

function skvd_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = skvd_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(skvd_url($key)) . '" class="' . trim(($key === 'stream' ? 'skvd-so-live' : '') . ($on ? ' skvd-so-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . skvd_icon(SKVD_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="skvd-bottomnav" aria-label="Lối tắt">' . $html . '<button type="button" class="skvd-menulist-switchbtn" aria-controls="skvd-strip" aria-expanded="false">' . skvd_icon('menu') . '<span>Menu</span></button></nav>';
}
