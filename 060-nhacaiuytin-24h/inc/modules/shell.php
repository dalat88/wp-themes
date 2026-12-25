<?php
defined('ABSPATH') || exit;

function nch_shell_toggle(): string
{
    return '<button class="nch-tinybtn nch-choices-togglebox" type="button" aria-controls="nch-column" aria-expanded="false" aria-label="Mở menu">' . nch_icon('menu') . '</button>';
}

function nch_shell_find(): string
{
    return '<form class="nch-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . nch_icon('search')
        . '<label class="screen-reader-text" for="nch-q">Tìm kiếm</label>'
        . '<input id="nch-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="nch-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="nch-relatedbox" id="nch-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function nch_shell_tools(): string
{
    $html = '<button class="nch-tinybtn nch-upper-method" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . nch_icon('moon') . nch_icon('sun') . '</button>';
    return '<div class="nch-upper-helpers">' . $html . nch_member_button() . '</div>';
}

function nch_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' nch-be-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (nch_menu('main') as $item) {
        $main .= $link($item, 'nch-column-path') . nch_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (nch_menu_view($item['url']) === 'stream' ? '<i class="nch-bullet" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'nch-column-path nch-column-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (nch_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (nch_featured() as $id => $l) {
        $cups .= '<a class="nch-column-cup' . ($here === $id ? ' nch-be-current' : '') . '" href="' . esc_url(nch_league_url($l)) . '"><span class="nch-column-shield">' . nch_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = nch_menu_links('top');
    return '<aside class="nch-column" id="nch-column" aria-label="Điều hướng"><div class="nch-column-lintel">' . nch_logo('nch-column-logotype')
        . '<button class="nch-tinybtn nch-column-shut" type="button" data-drawer-close aria-label="Đóng menu">' . nch_icon('close') . '</button></div>'
        . '<div class="nch-column-glide"><nav class="nch-column-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="nch-column-section" aria-labelledby="nch-rail-cups"><h2 class="nch-column-tagtext" id="nch-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="nch-column-section nch-column-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="nch-column-bottomline"><button class="nch-lightbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . nch_icon('moon') . nch_icon('sun')
        . '<span class="nch-lightbtn-dark">Giao diện tối</span><span class="nch-lightbtn-light">Giao diện sáng</span></button><span class="nch-column-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="nch-screenlayer" data-drawer-close aria-hidden="true"></div>';
}

function nch_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (nch_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? nch_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="nch-bottomline-pillar" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function nch_shell_social(): string
{
    $html = '';
    foreach (nch_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="nch-bottomline-sociallinks">' . $html . '</p>' : '';
}

function nch_shell_foot_bottom(): string
{
    return '<div class="nch-bottomline-bottom"><p class="nch-bottomline-wording">© ' . esc_html(nch_today('Y') . ' ' . nch_brand() . '. ' . nch_design('footer_note')) . '</p>'
        . '<nav class="nch-bottomline-notices" aria-label="Chính sách">' . nch_menu_links('legal') . '</nav>'
        . '<a class="nch-bottomline-rise" href="#main" aria-label="Lên đầu trang">' . nch_icon('up') . '</a></div>';
}

function nch_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = nch_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(nch_url($key)) . '" class="' . trim(($key === 'stream' ? 'nch-be-live' : '') . ($on ? ' nch-be-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . nch_icon(NCH_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="nch-bottombar" aria-label="Lối tắt">' . $html . '<button type="button" class="nch-choices-togglebox" aria-controls="nch-column" aria-expanded="false">' . nch_icon('menu') . '<span>Menu</span></button></nav>';
}
