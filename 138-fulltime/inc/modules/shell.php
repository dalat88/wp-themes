<?php
defined('ABSPATH') || exit;

function ft_shell_leagues(): string
{
    $here = (int) (ft_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (ft_featured() as $id => $l) {
        $html .= '<a href="' . esc_url(ft_league_url($l)) . '"' . ($here === $id ? ' aria-current="page"' : '') . '>' . ft_img('leagues', $id, 'Logo ' . $l['name'], 18) . '<span>' . esc_html($l['name']) . '</span></a>';
    }
    return '<nav class="ft-cups" aria-label="Giải đấu hàng đầu"><div class="ft-cups-inset">' . $html . '</div></nav>';
}

function ft_shell_toggle(): string
{
    return '<button class="ft-iconbtn ft-dropdown-togglebox" type="button" aria-controls="ft-flank" aria-expanded="false" aria-label="Mở menu">' . ft_icon('menu') . '</button>';
}

function ft_shell_find(): string
{
    return '<form class="ft-hunt" role="search" method="get" action="' . esc_url(home_url('/')) . '">' . ft_icon('search')
        . '<label class="screen-reader-text" for="ft-q">Tìm kiếm</label>'
        . '<input id="ft-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="' . esc_attr(get_search_query()) . '" autocomplete="off" aria-controls="ft-propose" aria-expanded="false" data-suggest>'
        . '<div class="ft-propose" id="ft-propose" role="region" aria-live="polite" hidden></div></form>';
}

function ft_shell_tools(): string
{
    $html = '<button class="ft-iconbtn ft-summit-setup" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . ft_icon('moon') . ft_icon('sun') . '</button>';
    return '<div class="ft-summit-utilities">' . $html . ft_member_button() . '</div>';
}

function ft_shell_rail(): string
{
    $link = fn (array $i, string $class) => '<a href="' . esc_url($i['url']) . '" class="' . $class . ($i['here'] ? ' ft-may-current' : '') . '"' . ($i['here'] ? ' aria-current="page"' : '') . '>';
    $main = '';
    foreach (ft_menu('main') as $item) {
        $main .= $link($item, 'ft-flank-hyperlink') . ft_menu_icon($item['url']) . '<span>' . esc_html($item['label']) . '</span>' . (ft_menu_view($item['url']) === 'stream' ? '<i class="ft-speck" aria-hidden="true"></i>' : '') . '</a>';
        foreach ($item['kids'] as $kid) {
            if ($kid['url'] !== $item['url']) {
                $main .= $link($kid, 'ft-flank-hyperlink ft-flank-kid') . '<span>' . esc_html($kid['label']) . '</span></a>';
            }
        }
    }
    $here = (int) (ft_ctx()['league']['id'] ?? 0);
    $cups = '';
    foreach (ft_featured() as $id => $l) {
        $cups .= '<a class="ft-flank-cup' . ($here === $id ? ' ft-may-current' : '') . '" href="' . esc_url(ft_league_url($l)) . '"><span class="ft-flank-badge">' . ft_img('leagues', $id, 'Logo ' . $l['name'], 20) . '</span><span>' . esc_html($l['name']) . '</span></a>';
    }
    $top = ft_menu_links('top');
    return '<aside class="ft-flank" id="ft-flank" aria-label="Điều hướng"><div class="ft-flank-masthead">' . ft_logo('ft-flank-logotype')
        . '<button class="ft-iconbtn ft-flank-dismiss" type="button" data-drawer-close aria-label="Đóng menu">' . ft_icon('close') . '</button></div>'
        . '<div class="ft-flank-roll"><nav class="ft-flank-route" aria-label="Menu chính">' . $main . '</nav>'
        . '<nav class="ft-flank-region" aria-labelledby="ft-rail-cups"><h2 class="ft-flank-lettering" id="ft-rail-cups">Giải đấu hàng đầu</h2>' . $cups . '</nav>'
        . ($top ? '<nav class="ft-flank-region ft-flank-data" aria-label="Liên kết nhanh">' . $top . '</nav>' : '') . '</div>'
        . '<div class="ft-flank-sole"><button class="ft-lightbtn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">' . ft_icon('moon') . ft_icon('sun')
        . '<span class="ft-lightbtn-dark">Giao diện tối</span><span class="ft-lightbtn-light">Giao diện sáng</span></button><span class="ft-flank-tz" title="Giờ Việt Nam">GMT+7</span></div></aside>'
        . '<div class="ft-screenlayer" data-drawer-close aria-hidden="true"></div>';
}

function ft_shell_foot_cols(bool $icons = false): string
{
    $html = '';
    foreach (ft_menu('foot') as $col) {
        $links = '';
        foreach ($col['kids'] as $kid) {
            $links .= '<li><a href="' . esc_url($kid['url']) . '">' . ($icons ? ft_menu_icon($kid['url']) : '') . esc_html($kid['label']) . '</a></li>';
        }
        $html .= $links === '' ? '' : '<nav class="ft-sole-colbox" aria-label="' . esc_attr($col['label']) . '"><h2>' . esc_html($col['label']) . '</h2><ul>' . $links . '</ul></nav>';
    }
    return $html;
}

function ft_shell_social(): string
{
    $html = '';
    foreach (ft_socials() as $label => $url) {
        $html .= '<a href="' . esc_url($url) . '" rel="noopener me" target="_blank">' . esc_html($label) . '</a>';
    }
    return $html ? '<p class="ft-sole-community">' . $html . '</p>' : '';
}

function ft_shell_foot_bottom(): string
{
    return '<div class="ft-sole-bottom"><p class="ft-sole-wording">© ' . esc_html(ft_today('Y') . ' ' . ft_brand() . '. ' . ft_design('footer_note')) . '</p>'
        . '<nav class="ft-sole-rules" aria-label="Chính sách">' . ft_menu_links('legal') . '</nav>'
        . '<a class="ft-sole-higher" href="#main" aria-label="Lên đầu trang">' . ft_icon('up') . '</a></div>';
}

function ft_shell_tabbar(array $tabs): string
{
    $html = '';
    $view = ft_ctx()['view'];
    foreach ($tabs as $key => $label) {
        $on = $view === $key || ($key === 'home' && is_front_page());
        $html .= '<a href="' . esc_url(ft_url($key)) . '" class="' . trim(($key === 'stream' ? 'ft-may-live' : '') . ($on ? ' ft-may-current' : '')) . '"' . ($on ? ' aria-current="page"' : '') . '>' . ft_icon(FT_VIEW_ICONS[$key]) . '<span>' . esc_html($label) . '</span></a>';
    }
    return '<nav class="ft-bottomnav" aria-label="Lối tắt">' . $html . '<button type="button" class="ft-dropdown-togglebox" aria-controls="ft-flank" aria-expanded="false">' . ft_icon('menu') . '<span>Menu</span></button></nav>';
}
