<?php
defined('ABSPATH') || exit;

function skli_shell_toggle(): string
{
    return '<button class="skli-tinybtn skli-dropdown-togglebox" type="button" aria-controls="skli-balcony" aria-expanded="false" aria-label="Mở menu">' . skli_icon('menu') . '</button>';
}

function skli_shell_find(): string
{
    return '<form class="skli-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . skli_icon('search')
        . '<label class="screen-reader-text" for="skli-q">Tìm kiếm</label>'
        . '<input id="skli-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="skli-related" aria-expanded="false" data-suggest>'
        . '<div class="skli-related" id="skli-related" role="region" aria-live="polite" hidden></div></form>';
}

function skli_shell_tools(): string
{
    $html = '<button class="skli-tinybtn skli-apex-manner" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . skli_icon('moon') . skli_icon('sun') . '</button>';
    return '<div class="skli-apex-toolkit">' . $html . skli_member_button() . '</div>';
}

function skli_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' skli-has-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (skli_menu('main') as $item) {
        $main .= $link($item, 'skli-balcony-jump') . skli_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (skli_menu_view($item['url']) === 'stream' ? '<i class="skli-blip" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'skli-balcony-jump skli-balcony-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (skli_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (skli_featured() as $id => $l) {
        $cups .= '<a class="skli-balcony-cup' . ($here === $id ? ' skli-has-current' : '') . '" href="' . esc_url(skli_league_url($l)) . '"><span class="skli-balcony-teamlogo">' . skli_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = skli_menu_links('top');
    return '<aside class="skli-balcony" id="skli-balcony" aria-label="Điều hướng"><div class="skli-balcony-header">' . skli_logo('skli-balcony-trademark')
        . '<button class="skli-tinybtn skli-balcony-dismiss" type="button" data-drawer-close aria-label="Đóng menu">' . skli_icon('close') . '</button></div>'
        . '<div class="skli-balcony-scroller"><nav class="skli-balcony-pilot" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="skli-balcony-chapter" aria-labelledby="skli-rail-cups"><h2 class="skli-balcony-titlebit" id="skli-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="skli-balcony-chapter skli-balcony-infobox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="skli-balcony-ending"><button class="skli-lightbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . skli_icon('moon') . skli_icon('sun')
        . '<span class="skli-lightbtn-dark">Giao diện tối</span><span class="skli-lightbtn-light">Giao diện sáng</span></button><span class="skli-balcony-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="skli-mask" data-drawer-close aria-hidden="true"></div>';
}

function skli_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (skli_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? skli_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="skli-ending-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function skli_shell_social(): string
{
    $html = '';
    foreach (skli_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="skli-ending-sociallinks">' . $html . '</p>' : '';
}

function skli_shell_foot_bottom(): string
{
    return '<div class="skli-ending-bottom"><p class="skli-ending-content">© ' . esc_html(skli_today('Y') . ' ' . skli_brand() . '. ' . skli_design('footer_note')) . '</p>'
        . '<nav class="skli-ending-terms" aria-label="Chính sách">' . skli_menu_links('legal') . '</nav>'
        . '<a class="skli-ending-ascend" href="#main" aria-label="Lên đầu trang">' . skli_icon('up') . '</a></div>';
}

function skli_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = skli_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(skli_url($key)) . '" class="' . trim(($key === 'stream' ? 'skli-has-live' : '') . ($on ? ' skli-has-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . skli_icon(SKLI_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="skli-dock" aria-label="Lối tắt">' . $html . '<button type="button" class="skli-dropdown-togglebox" aria-controls="skli-balcony" aria-expanded="false">' . skli_icon('menu') . '<span>Menu</span></button></nav>';
}
