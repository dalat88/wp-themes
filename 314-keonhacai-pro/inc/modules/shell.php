<?php
defined('ABSPATH') || exit;

function knp_shell_bar(): string
{
    return '<div class="knp-ledge"><div class="knp-ledge-inlay"><span class="knp-ledge-daybox">' . esc_html(knp_date_label(knp_today())) . ' · GMT+7</span><nav class="knp-ledge-anchors" aria-label="Liên kết nhanh">' . knp_menu_links('top') . '</nav></div></div>';
}

function knp_shell_leagues(): string
{
    $here = (int) (knp_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (knp_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(knp_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . knp_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="knp-cups" aria-label="Giải đấu hàng đầu"><div class="knp-cups-inlay">' . $html . '</div></nav>';
}

function knp_shell_toggle(): string
{
    return '<button class="knp-tinybtn knp-commands-flipbtn" type="button" aria-controls="knp-bench" aria-expanded="false" aria-label="Mở menu">' . knp_icon('menu') . '</button>';
}

function knp_shell_find(): string
{
    return '<form class="knp-lookup" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . knp_icon('search')
        . '<label class="screen-reader-text" for="knp-q">Tìm kiếm</label>'
        . '<input id="knp-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="knp-recommend" aria-expanded="false" data-suggest>'
        . '<div class="knp-recommend" id="knp-recommend" role="region" aria-live="polite" hidden></div></form>';
}

function knp_shell_tools(): string
{
    $html = '<button class="knp-tinybtn knp-high-setup" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knp_icon('moon') . knp_icon('sun') . '</button>';
    return '<div class="knp-high-utilities">' . $html . knp_member_button() . '</div>';
}

function knp_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' knp-has-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (knp_menu('main') as $item) {
        $main .= $link($item, 'knp-bench-jump') . knp_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (knp_menu_view($item['url']) === 'stream' ? '<i class="knp-blip" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'knp-bench-jump knp-bench-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (knp_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (knp_featured() as $id => $l) {
        $cups .= '<a class="knp-bench-cup' . ($here === $id ? ' knp-has-current' : '') . '" href="' . esc_url(knp_league_url($l)) . '"><span class="knp-bench-insignia">' . knp_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = knp_menu_links('top');
    return '<aside class="knp-bench" id="knp-bench" aria-label="Điều hướng"><div class="knp-bench-capline">' . knp_logo('knp-bench-logotype')
        . '<button class="knp-tinybtn knp-bench-closing" type="button" data-drawer-close aria-label="Đóng menu">' . knp_icon('close') . '</button></div>'
        . '<div class="knp-bench-roll"><nav class="knp-bench-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="knp-bench-chapter" aria-labelledby="knp-rail-cups"><h2 class="knp-bench-titlebit" id="knp-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="knp-bench-chapter knp-bench-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="knp-bench-tailend"><button class="knp-lampbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . knp_icon('moon') . knp_icon('sun')
        . '<span class="knp-lampbtn-dark">Giao diện tối</span><span class="knp-lampbtn-light">Giao diện sáng</span></button><span class="knp-bench-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="knp-screenlayer" data-drawer-close aria-hidden="true"></div>';
}

function knp_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (knp_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? knp_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="knp-tailend-stackcol" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function knp_shell_social(): string
{
    $html = '';
    foreach (knp_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="knp-tailend-networks">' . $html . '</p>' : '';
}

function knp_shell_foot_bottom(): string
{
    return '<div class="knp-tailend-bottom"><p class="knp-tailend-prose">© ' . esc_html(knp_today('Y') . ' ' . knp_brand() . '. ' . knp_design('footer_note')) . '</p>'
        . '<nav class="knp-tailend-rules" aria-label="Chính sách">' . knp_menu_links('legal') . '</nav>'
        . '<a class="knp-tailend-gain" href="#main" aria-label="Lên đầu trang">' . knp_icon('up') . '</a></div>';
}

function knp_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = knp_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(knp_url($key)) . '" class="' . trim(($key === 'stream' ? 'knp-has-live' : '') . ($on ? ' knp-has-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . knp_icon(KNP_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="knp-bottomnav" aria-label="Lối tắt">' . $html . '<button type="button" class="knp-commands-flipbtn" aria-controls="knp-bench" aria-expanded="false">' . knp_icon('menu') . '<span>Menu</span></button></nav>';
}
