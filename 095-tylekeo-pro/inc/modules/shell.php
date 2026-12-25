<?php
defined('ABSPATH') || exit;

function tlp_shell_toggle(): string
{
    return '<button class="tlp-iconbtn tlp-choices-swapbtn" type="button" aria-controls="tlp-flank" aria-expanded="false" aria-label="Mở menu">' . tlp_icon('menu') . '</button>';
}

function tlp_shell_find(): string
{
    return '<form class="tlp-lookup" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . tlp_icon('search')
        . '<label class="screen-reader-text" for="tlp-q">Tìm kiếm</label>'
        . '<input id="tlp-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="tlp-related" aria-expanded="false" data-suggest>'
        . '<div class="tlp-related" id="tlp-related" role="region" aria-live="polite" hidden></div></form>';
}

function tlp_shell_tools(): string
{
    $html = '<button class="tlp-iconbtn tlp-apex-style" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . tlp_icon('moon') . tlp_icon('sun') . '</button>';
    return '<div class="tlp-apex-helpers">' . $html . tlp_member_button() . '</div>';
}

function tlp_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' tlp-so-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (tlp_menu('main') as $item) {
        $main .= $link($item, 'tlp-flank-anchor') . tlp_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (tlp_menu_view($item['url']) === 'stream' ? '<i class="tlp-speck" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'tlp-flank-anchor tlp-flank-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (tlp_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (tlp_featured() as $id => $l) {
        $cups .= '<a class="tlp-flank-cup' . ($here === $id ? ' tlp-so-current' : '') . '" href="' . esc_url(tlp_league_url($l)) . '"><span class="tlp-flank-clubmark">' . tlp_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = tlp_menu_links('top');
    return '<aside class="tlp-flank" id="tlp-flank" aria-label="Điều hướng"><div class="tlp-flank-toprow">' . tlp_logo('tlp-flank-symbol')
        . '<button class="tlp-iconbtn tlp-flank-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . tlp_icon('close') . '</button></div>'
        . '<div class="tlp-flank-roll"><nav class="tlp-flank-course" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="tlp-flank-area" aria-labelledby="tlp-rail-cups"><h2 class="tlp-flank-namebox" id="tlp-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="tlp-flank-area tlp-flank-aboutbox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="tlp-flank-bedrock"><button class="tlp-lightbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . tlp_icon('moon') . tlp_icon('sun')
        . '<span class="tlp-lightbtn-dark">Giao diện tối</span><span class="tlp-lightbtn-light">Giao diện sáng</span></button><span class="tlp-flank-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="tlp-mask" data-drawer-close aria-hidden="true"></div>';
}

function tlp_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (tlp_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? tlp_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="tlp-bedrock-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function tlp_shell_social(): string
{
    $html = '';
    foreach (tlp_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="tlp-bedrock-networks">' . $html . '</p>' : '';
}

function tlp_shell_foot_bottom(): string
{
    return '<div class="tlp-bedrock-bottom"><p class="tlp-bedrock-writing">© ' . esc_html(tlp_today('Y') . ' ' . tlp_brand() . '. ' . tlp_design('footer_note')) . '</p>'
        . '<nav class="tlp-bedrock-lawbox" aria-label="Chính sách">' . tlp_menu_links('legal') . '</nav>'
        . '<a class="tlp-bedrock-higher" href="#main" aria-label="Lên đầu trang">' . tlp_icon('up') . '</a></div>';
}

function tlp_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = tlp_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(tlp_url($key)) . '" class="' . trim(($key === 'stream' ? 'tlp-so-live' : '') . ($on ? ' tlp-so-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . tlp_icon(TLP_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="tlp-bottomnav" aria-label="Lối tắt">' . $html . '<button type="button" class="tlp-choices-swapbtn" aria-controls="tlp-flank" aria-expanded="false">' . tlp_icon('menu') . '<span>Menu</span></button></nav>';
}
