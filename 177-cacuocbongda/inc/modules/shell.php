<?php
defined('ABSPATH') || exit;

function ccb_shell_toggle(): string
{
    return '<button class="ccb-tinybtn ccb-menubox-swapbtn" type="button" aria-controls="ccb-strip" aria-expanded="false" aria-label="Mở menu">' . ccb_icon('menu') . '</button>';
}

function ccb_shell_find(): string
{
    return '<form class="ccb-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . ccb_icon('search')
        . '<label class="screen-reader-text" for="ccb-q">Tìm kiếm</label>'
        . '<input id="ccb-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="ccb-propose" aria-expanded="false" data-suggest>'
        . '<div class="ccb-propose" id="ccb-propose" role="region" aria-live="polite" hidden></div></form>';
}

function ccb_shell_tools(): string
{
    $html = '<button class="ccb-tinybtn ccb-apex-style" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . ccb_icon('moon') . ccb_icon('sun') . '</button>';
    return '<div class="ccb-apex-toolbar">' . $html . ccb_member_button() . '</div>';
}

function ccb_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' ccb-at-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (ccb_menu('main') as $item) {
        $main .= $link($item, 'ccb-strip-hyperlink') . ccb_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (ccb_menu_view($item['url']) === 'stream' ? '<i class="ccb-point" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'ccb-strip-hyperlink ccb-strip-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (ccb_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (ccb_featured() as $id => $l) {
        $cups .= '<a class="ccb-strip-cup' . ($here === $id ? ' ccb-at-current' : '') . '" href="' . esc_url(ccb_league_url($l)) . '"><span class="ccb-strip-coat">' . ccb_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = ccb_menu_links('top');
    return '<aside class="ccb-strip" id="ccb-strip" aria-label="Điều hướng"><div class="ccb-strip-lintel">' . ccb_logo('ccb-strip-crestmark')
        . '<button class="ccb-tinybtn ccb-strip-cancel" type="button" data-drawer-close aria-label="Đóng menu">' . ccb_icon('close') . '</button></div>'
        . '<div class="ccb-strip-overflow"><nav class="ccb-strip-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="ccb-strip-chapter" aria-labelledby="ccb-rail-cups"><h2 class="ccb-strip-titlebit" id="ccb-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="ccb-strip-chapter ccb-strip-infobox" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="ccb-strip-ending"><button class="ccb-lightbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . ccb_icon('moon') . ccb_icon('sun')
        . '<span class="ccb-lightbtn-dark">Giao diện tối</span><span class="ccb-lightbtn-light">Giao diện sáng</span></button><span class="ccb-strip-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="ccb-shadebox" data-drawer-close aria-hidden="true"></div>';
}

function ccb_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (ccb_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? ccb_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="ccb-ending-colbox" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function ccb_shell_social(): string
{
    $html = '';
    foreach (ccb_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="ccb-ending-sociallinks">' . $html . '</p>' : '';
}

function ccb_shell_foot_bottom(): string
{
    return '<div class="ccb-ending-bottom"><p class="ccb-ending-content">© ' . esc_html(ccb_today('Y') . ' ' . ccb_brand() . '. ' . ccb_design('footer_note')) . '</p>'
        . '<nav class="ccb-ending-lawful" aria-label="Chính sách">' . ccb_menu_links('legal') . '</nav>'
        . '<a class="ccb-ending-ascend" href="#main" aria-label="Lên đầu trang">' . ccb_icon('up') . '</a></div>';
}

function ccb_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = ccb_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(ccb_url($key)) . '" class="' . trim(($key === 'stream' ? 'ccb-at-live' : '') . ($on ? ' ccb-at-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . ccb_icon(CCB_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="ccb-bottombar" aria-label="Lối tắt">' . $html . '<button type="button" class="ccb-menubox-swapbtn" aria-controls="ccb-strip" aria-expanded="false">' . ccb_icon('menu') . '<span>Menu</span></button></nav>';
}
