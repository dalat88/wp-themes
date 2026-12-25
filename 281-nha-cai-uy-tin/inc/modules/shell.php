<?php
defined('ABSPATH') || exit;

function nct_shell_toggle(): string
{
    return '<button class="nct-glyphbtn nct-menubox-turnbtn" type="button" aria-controls="nct-bench" aria-expanded="false" aria-label="Mở menu">' . nct_icon('menu') . '</button>';
}

function nct_shell_find(): string
{
    return '<form class="nct-discover" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . nct_icon('search')
        . '<label class="screen-reader-text" for="nct-q">Tìm kiếm</label>'
        . '<input id="nct-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="nct-relatedbox" aria-expanded="false" data-suggest>'
        . '<div class="nct-relatedbox" id="nct-relatedbox" role="region" aria-live="polite" hidden></div></form>';
}

function nct_shell_tools(): string
{
    $html = '<button class="nct-glyphbtn nct-summit-modality" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . nct_icon('moon') . nct_icon('sun') . '</button>';
    return '<div class="nct-summit-gear">' . $html . nct_member_button() . '</div>';
}

function nct_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' nct-can-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (nct_menu('main') as $item) {
        $main .= $link($item, 'nct-bench-ref') . nct_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (nct_menu_view($item['url']) === 'stream' ? '<i class="nct-point" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'nct-bench-ref nct-bench-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (nct_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (nct_featured() as $id => $l) {
        $cups .= '<a class="nct-bench-cup' . ($here === $id ? ' nct-can-current' : '') . '" href="' . esc_url(nct_league_url($l)) . '"><span class="nct-bench-coat">' . nct_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = nct_menu_links('top');
    return '<aside class="nct-bench" id="nct-bench" aria-label="Điều hướng"><div class="nct-bench-caption">' . nct_logo('nct-bench-symbol')
        . '<button class="nct-glyphbtn nct-bench-dismiss" type="button" data-drawer-close aria-label="Đóng menu">' . nct_icon('close') . '</button></div>'
        . '<div class="nct-bench-glide"><nav class="nct-bench-compass" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="nct-bench-sector" aria-labelledby="nct-rail-cups"><h2 class="nct-bench-lettering" id="nct-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="nct-bench-sector nct-bench-summary" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="nct-bench-bottomline"><button class="nct-daynight" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . nct_icon('moon') . nct_icon('sun')
        . '<span class="nct-daynight-dark">Giao diện tối</span><span class="nct-daynight-light">Giao diện sáng</span></button><span class="nct-bench-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="nct-underlay" data-drawer-close aria-hidden="true"></div>';
}

function nct_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (nct_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? nct_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="nct-bottomline-vertical" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function nct_shell_social(): string
{
    $html = '';
    foreach (nct_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="nct-bottomline-contacts">' . $html . '</p>' : '';
}

function nct_shell_foot_bottom(): string
{
    return '<div class="nct-bottomline-bottom"><p class="nct-bottomline-wording">© ' . esc_html(nct_today('Y') . ' ' . nct_brand() . '. ' . nct_design('footer_note')) . '</p>'
        . '<nav class="nct-bottomline-notices" aria-label="Chính sách">' . nct_menu_links('legal') . '</nav>'
        . '<a class="nct-bottomline-gain" href="#main" aria-label="Lên đầu trang">' . nct_icon('up') . '</a></div>';
}

function nct_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = nct_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(nct_url($key)) . '" class="' . trim(($key === 'stream' ? 'nct-can-live' : '') . ($on ? ' nct-can-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . nct_icon(NCT_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="nct-bottomnav" aria-label="Lối tắt">' . $html . '<button type="button" class="nct-menubox-turnbtn" aria-controls="nct-bench" aria-expanded="false">' . nct_icon('menu') . '<span>Menu</span></button></nav>';
}
