<?php
defined('ABSPATH') || exit;

function kni_shell_toggle(): string
{
    return '<button class="kni-roundbtn kni-menubox-turnbtn" type="button" aria-controls="kni-bench" aria-expanded="false" aria-label="Mở menu">' . kni_icon('menu') . '</button>';
}

function kni_shell_find(): string
{
    return '<form class="kni-searchbox" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . kni_icon('search')
        . '<label class="screen-reader-text" for="kni-q">Tìm kiếm</label>'
        . '<input id="kni-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="kni-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="kni-relatedbox" id="kni-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function kni_shell_tools(): string
{
    $html = '<button class="kni-roundbtn kni-apex-setup" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kni_icon('moon') . kni_icon('sun') . '</button>';
    return '<div class="kni-apex-utilities">' . $html . kni_member_button() . '</div>';
}

function kni_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' kni-so-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (kni_menu('main') as $item) {
        $main .= $link($item, 'kni-bench-ref') . kni_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (kni_menu_view($item['url']) === 'stream' ? '<i class="kni-blip" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'kni-bench-ref kni-bench-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (kni_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (kni_featured() as $id => $l) {
        $cups .= '<a class="kni-bench-cup' . ($here === $id ? ' kni-so-current' : '') . '" href="' . esc_url(kni_league_url($l)) . '"><span class="kni-bench-badge">' . kni_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = kni_menu_links('top');
    return '<aside class="kni-bench" id="kni-bench" aria-label="Điều hướng"><div class="kni-bench-masthead">' . kni_logo('kni-bench-trademark')
        . '<button class="kni-roundbtn kni-bench-shut" type="button" data-drawer-close aria-label="Đóng menu">' . kni_icon('close') . '</button></div>'
        . '<div class="kni-bench-swipe"><nav class="kni-bench-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="kni-bench-section" aria-labelledby="kni-rail-cups"><h2 class="kni-bench-tagtext" id="kni-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="kni-bench-section kni-bench-details" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="kni-bench-plinth"><button class="kni-skinbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . kni_icon('moon') . kni_icon('sun')
        . '<span class="kni-skinbtn-dark">Giao diện tối</span><span class="kni-skinbtn-light">Giao diện sáng</span></button><span class="kni-bench-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="kni-screenlayer" data-drawer-close aria-hidden="true"></div>';
}

function kni_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (kni_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? kni_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="kni-plinth-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function kni_shell_social(): string
{
    $html = '';
    foreach (kni_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="kni-plinth-sharebar">' . $html . '</p>' : '';
}

function kni_shell_foot_bottom(): string
{
    return '<div class="kni-plinth-bottom"><p class="kni-plinth-wording">© ' . esc_html(kni_today('Y') . ' ' . kni_brand() . '. ' . kni_design('footer_note')) . '</p>'
        . '<nav class="kni-plinth-lawful" aria-label="Chính sách">' . kni_menu_links('legal') . '</nav>'
        . '<a class="kni-plinth-higher" href="#main" aria-label="Lên đầu trang">' . kni_icon('up') . '</a></div>';
}

function kni_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = kni_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(kni_url($key)) . '" class="' . trim(($key === 'stream' ? 'kni-so-live' : '') . ($on ? ' kni-so-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . kni_icon(KNI_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="kni-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="kni-menubox-turnbtn" aria-controls="kni-bench" aria-expanded="false">' . kni_icon('menu') . '<span>Menu</span></button></nav>';
}
