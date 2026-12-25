<?php
defined('ABSPATH') || exit;

function skpr_shell_toggle(): string
{
    return '<button class="skpr-tinybtn skpr-dropdown-togglebox" type="button" aria-controls="skpr-sidestrip" aria-expanded="false" aria-label="Mở menu">' . skpr_icon('menu') . '</button>';
}

function skpr_shell_find(): string
{
    return '<form class="skpr-lookup" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . skpr_icon('search')
        . '<label class="screen-reader-text" for="skpr-q">Tìm kiếm</label>'
        . '<input id="skpr-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="skpr-related" aria-expanded="false" data-suggest>'
        . '<div class="skpr-related" id="skpr-related" role="region" aria-live="polite" hidden></div></form>';
}

function skpr_shell_tools(): string
{
    $html = '<button class="skpr-tinybtn skpr-apex-setup" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . skpr_icon('moon') . skpr_icon('sun') . '</button>';
    return '<div class="skpr-apex-gear">' . $html . skpr_member_button() . '</div>';
}

function skpr_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' skpr-with-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (skpr_menu('main') as $item) {
        $main .= $link($item, 'skpr-sidestrip-jump') . skpr_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (skpr_menu_view($item['url']) === 'stream' ? '<i class="skpr-point" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'skpr-sidestrip-jump skpr-sidestrip-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (skpr_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (skpr_featured() as $id => $l) {
        $cups .= '<a class="skpr-sidestrip-cup' . ($here === $id ? ' skpr-with-current' : '') . '" href="' . esc_url(skpr_league_url($l)) . '"><span class="skpr-sidestrip-teamlogo">' . skpr_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = skpr_menu_links('top');
    return '<aside class="skpr-sidestrip" id="skpr-sidestrip" aria-label="Điều hướng"><div class="skpr-sidestrip-frontline">' . skpr_logo('skpr-sidestrip-logotype')
        . '<button class="skpr-tinybtn skpr-sidestrip-exit" type="button" data-drawer-close aria-label="Đóng menu">' . skpr_icon('close') . '</button></div>'
        . '<div class="skpr-sidestrip-slider"><nav class="skpr-sidestrip-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="skpr-sidestrip-section" aria-labelledby="skpr-rail-cups"><h2 class="skpr-sidestrip-namebox" id="skpr-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="skpr-sidestrip-section skpr-sidestrip-details" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="skpr-sidestrip-ending"><button class="skpr-tonebtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . skpr_icon('moon') . skpr_icon('sun')
        . '<span class="skpr-tonebtn-dark">Giao diện tối</span><span class="skpr-tonebtn-light">Giao diện sáng</span></button><span class="skpr-sidestrip-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="skpr-mask" data-drawer-close aria-hidden="true"></div>';
}

function skpr_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (skpr_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? skpr_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="skpr-ending-lane" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function skpr_shell_social(): string
{
    $html = '';
    foreach (skpr_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="skpr-ending-networks">' . $html . '</p>' : '';
}

function skpr_shell_foot_bottom(): string
{
    return '<div class="skpr-ending-bottom"><p class="skpr-ending-prose">© ' . esc_html(skpr_today('Y') . ' ' . skpr_brand() . '. ' . skpr_design('footer_note')) . '</p>'
        . '<nav class="skpr-ending-notices" aria-label="Chính sách">' . skpr_menu_links('legal') . '</nav>'
        . '<a class="skpr-ending-climb" href="#main" aria-label="Lên đầu trang">' . skpr_icon('up') . '</a></div>';
}

function skpr_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = skpr_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(skpr_url($key)) . '" class="' . trim(($key === 'stream' ? 'skpr-with-live' : '') . ($on ? ' skpr-with-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . skpr_icon(SKPR_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="skpr-thumbbar" aria-label="Lối tắt">' . $html . '<button type="button" class="skpr-dropdown-togglebox" aria-controls="skpr-sidestrip" aria-expanded="false">' . skpr_icon('menu') . '<span>Menu</span></button></nav>';
}
