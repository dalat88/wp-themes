<?php
defined('ABSPATH') || exit;

function skts_shell_toggle(): string
{
    return '<button class="skts-roundbtn skts-menubox-onoff" type="button" aria-controls="skts-margins" aria-expanded="false" aria-label="Mở menu">' . skts_icon('menu') . '</button>';
}

function skts_shell_find(): string
{
    return '<form class="skts-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . skts_icon('search')
        . '<label class="screen-reader-text" for="skts-q">Tìm kiếm</label>'
        . '<input id="skts-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="skts-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="skts-relatedbox" id="skts-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function skts_shell_tools(): string
{
    $html = '<button class="skts-roundbtn skts-upper-style" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . skts_icon('moon') . skts_icon('sun') . '</button>';
    return '<div class="skts-upper-toolbar">' . $html . skts_member_button() . '</div>';
}

function skts_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' skts-can-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (skts_menu('main') as $item) {
        $main .= $link($item, 'skts-margins-jump') . skts_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (skts_menu_view($item['url']) === 'stream' ? '<i class="skts-bullet" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'skts-margins-jump skts-margins-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (skts_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (skts_featured() as $id => $l) {
        $cups .= '<a class="skts-margins-cup' . ($here === $id ? ' skts-can-current' : '') . '" href="' . esc_url(skts_league_url($l)) . '"><span class="skts-margins-teamlogo">' . skts_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = skts_menu_links('top');
    return '<aside class="skts-margins" id="skts-margins" aria-label="Điều hướng"><div class="skts-margins-frontline">' . skts_logo('skts-margins-symbol')
        . '<button class="skts-roundbtn skts-margins-exit" type="button" data-drawer-close aria-label="Đóng menu">' . skts_icon('close') . '</button></div>'
        . '<div class="skts-margins-scroller"><nav class="skts-margins-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="skts-margins-section" aria-labelledby="skts-rail-cups"><h2 class="skts-margins-titlebit" id="skts-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="skts-margins-section skts-margins-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="skts-margins-ending"><button class="skts-themebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . skts_icon('moon') . skts_icon('sun')
        . '<span class="skts-themebtn-dark">Giao diện tối</span><span class="skts-themebtn-light">Giao diện sáng</span></button><span class="skts-margins-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="skts-shadebox" data-drawer-close aria-hidden="true"></div>';
}

function skts_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (skts_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? skts_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="skts-ending-pillar" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function skts_shell_social(): string
{
    $html = '';
    foreach (skts_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="skts-ending-sharebar">' . $html . '</p>' : '';
}

function skts_shell_foot_bottom(): string
{
    return '<div class="skts-ending-bottom"><p class="skts-ending-wording">© ' . esc_html(skts_today('Y') . ' ' . skts_brand() . '. ' . skts_design('footer_note')) . '</p>'
        . '<nav class="skts-ending-lawful" aria-label="Chính sách">' . skts_menu_links('legal') . '</nav>'
        . '<a class="skts-ending-ascend" href="#main" aria-label="Lên đầu trang">' . skts_icon('up') . '</a></div>';
}

function skts_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = skts_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(skts_url($key)) . '" class="' . trim(($key === 'stream' ? 'skts-can-live' : '') . ($on ? ' skts-can-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . skts_icon(SKTS_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="skts-bottomnav" aria-label="Lối tắt">' . $html . '<button type="button" class="skts-menubox-onoff" aria-controls="skts-margins" aria-expanded="false">' . skts_icon('menu') . '<span>Menu</span></button></nav>';
}
