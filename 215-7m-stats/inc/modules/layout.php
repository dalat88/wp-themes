<?php
defined('ABSPATH') || exit;

const SVST_VIEW_ICONS = ['home' => 'home', 'streams' => 'live', 'fixtures' => 'calendar', 'results' => 'check', 'odds' => 'odds', 'odds-live' => 'odds', 'standings' => 'table', 'leagues' => 'trophy', 'video' => 'play'];

add_filter('svst_menu_view', static fn ($url, $view) => isset(SVST_VIEW_ICONS[$view]) ? svst_url($view) : $url, 10, 2);
add_filter('svst_menu_section', static function ($urls) {
    $section = SVST_ROUTE_SECTION[svst_route()] ?? '';
    if ($section !== '') {
        return [svst_url($section)];
    }
    return is_singular('post') ? array_map(static fn ($c) => (string) get_category_link($c), get_the_category()) : $urls;
});

function svst_icon(string $name): string {
    $paths = [
        'live' => '<circle cx="12" cy="12" r="3"/><path d="M7.8 16.2a6 6 0 0 1 0-8.4M16.2 7.8a6 6 0 0 1 0 8.4M4.9 19.1a10 10 0 0 1 0-14.2M19.1 4.9a10 10 0 0 1 0 14.2"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 10h18M8 3v4M16 3v4"/>',
        'check' => '<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>',
        'odds' => '<path d="M4 19V9M10 19V5M16 19v-7M22 19H2"/>',
        'table' => '<rect x="3" y="4" width="18" height="16" rx="3"/><path d="M3 10h18M3 15h18M9 4v16"/>',
        'trophy' => '<path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0V4zM7 6H4v2a3 3 0 0 0 3 3M17 6h3v2a3 3 0 0 1-3 3"/>',
        'play' => '<rect x="2" y="5" width="20" height="14" rx="4"/><path d="m10 9 5 3-5 3V9z"/>',
        'tv' => '<rect x="3" y="6" width="18" height="13" rx="3"/><path d="m8 2 4 4 4-4"/>',
        'home' => '<path d="M3 11 12 4l9 7v8a2 2 0 0 1-2 2h-4v-6H9v6H5a2 2 0 0 1-2-2z"/>',
        'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
        'moon' => '<path d="M21 12.8A9 9 0 1 1 11.2 3 7 7 0 0 0 21 12.8z"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
        'chev' => '<path d="m9 6 6 6-6 6"/>',
        'chev-l' => '<path d="m15 6-6 6 6 6"/>',
        'pin' => '<path d="M12 21s-7-6.1-7-11a7 7 0 0 1 14 0c0 4.9-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
        'whistle' => '<circle cx="9" cy="14" r="6"/><path d="M13 10 21 6v4l-6 3"/>',
    ];
    return '<svg class="m7-ic" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . ($paths[$name] ?? '') . '</svg>';
}

function svst_live_count(): int {
    return count(svst_live()['matches']);
}

function svst_brand(string $file): string {
    return get_stylesheet_directory_uri() . "/assets/img/$file";
}

function svst_brand_logo(bool $priority = false): string {
    $own = wp_get_attachment_image((int) get_theme_mod('custom_logo', 0), 'full', false, ['alt' => SVST_SITE['brand'], 'loading' => $priority ? 'eager' : 'lazy']);
    if ($own) {
        return '<span class="m7-brand-logo">' . $own . '</span>';
    }
    return sprintf(
        '<span class="m7-brand-logo"><img src="%s" width="630" height="140" alt="%s"%s></span>',
        esc_url(svst_brand('logo.webp')), esc_attr(SVST_SITE['brand']),
        $priority ? ' fetchpriority="high"' : ' loading="lazy"'
    );
}

function svst_render_header(): void {
    $live = svst_live_count();
    $catalog = svst_league_catalog();
    ?>
    <?php
    $h1 = svst_route()==='home' ? SVST_SITE['keyword'] : svst_h1();
    $tag = svst_route() && svst_route() !== 'home' ? 'h1' : 'p';
    ?>
    <div class="m7-topline"><div class="m7-wrap">
        <<?php echo $tag; ?> class="m7-topline-h"><?php echo esc_html($h1 ?: get_bloginfo('name')); ?></<?php echo $tag; ?>>
        <nav class="m7-topline-links" aria-label="Liên kết nhanh"><?php echo svst_menu_links('top'); ?></nav>
        <span><?php echo esc_html(svst_day_long(svst_day())); ?></span>
    </div></div>
    <header class="m7-header" id="m7-top">
        <div class="m7-wrap m7-header-bar">
            <a class="m7-brand" href="<?php echo esc_url(home_url('/')); ?>" rel="home" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?> – Trang chủ">
                <?php echo svst_brand_logo(true); ?>
                <span class="m7-brand-text"><b>Livescore</b><small>Dữ liệu bóng đá</small></span>
            </a>
            <nav class="m7-nav" aria-label="Điều hướng chính">
                <?php foreach (svst_menu('main') as $item) :
                    $is_live = $item['url'] === svst_url('streams'); ?>
                    <a class="m7-nav-link<?php echo $item['here'] ? ' m7-is-active' : ''; ?>" href="<?php echo esc_url($item['url']); ?>"<?php echo $item['here'] ? ' aria-current="page"' : ''; ?>>
                        <?php if ($is_live) : ?><span class="m7-dot" aria-hidden="true"></span><?php endif; ?>
                        <?php echo esc_html($item['label']); ?>
                        <?php if ($is_live && $live) : ?><span class="m7-badge" data-live-count><?php echo (int) $live; ?></span><?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </nav>
            <?php echo svst_member_button(); ?>
            <button class="m7-icon-btn" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối">
                <span class="m7-only-light"><?php echo svst_icon('moon'); ?></span>
                <span class="m7-only-dark"><?php echo svst_icon('sun'); ?></span>
            </button>
        </div>
        <div class="m7-subnav">
            <div class="m7-wrap m7-subnav-inner m7-scroll-x">
                <?php foreach (svst_top_leagues() as $id => $short) :
                    $league = $catalog[$id] ?? ['id' => $id, 'name' => $short]; ?>
                    <a class="m7-chip" href="<?php echo esc_url(svst_url_league($league)); ?>">
                        <?php echo svst_league_logo($league, 18); ?><span><?php echo esc_html($short); ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </header>
    <nav class="m7-tabbar" aria-label="Điều hướng nhanh">
        <?php
        $tabs = ['home' => 'Trang chủ', 'streams' => 'Trực tiếp', 'fixtures' => 'Lịch', 'standings' => 'BXH', 'video' => 'Video'];
        foreach ($tabs as $key => $label) :
            $url = svst_url($key);
            $icon = SVST_VIEW_ICONS[$key];
            $active = $key === 'home' ? svst_route() === 'home' : (SVST_ROUTE_SECTION[svst_route()] ?? '') === $key; ?>
            <a class="m7-tabbar-item<?php echo $active ? ' m7-is-active' : ''; ?>" href="<?php echo esc_url($url); ?>">
                <?php echo svst_icon($icon); ?>
                <span><?php echo esc_html($label); ?></span>
                <?php if ($key === 'streams' && $live) : ?><span class="m7-badge"><?php echo (int) $live; ?></span><?php endif; ?>
            </a>
        <?php endforeach; ?>
    </nav>
    <?php
}

function svst_render_footer(): void {
    $catalog = svst_league_catalog();

    ?>
    <footer class="m7-footer">
        <div class="m7-wrap m7-footer-grid">
            <div class="m7-footer-about">
                <a class="m7-brand" href="<?php echo esc_url(home_url('/')); ?>">
                    <?php echo svst_brand_logo(); ?>
                    <span class="m7-brand-text"><b>Livescore</b><small>Dữ liệu bóng đá</small></span>
                </a>
                <p>Tỷ số trực tiếp, lịch thi đấu, kết quả, tỷ lệ kèo và bảng xếp hạng <?php echo esc_html(number_format(count($catalog), 0, ',', '.')); ?> giải đấu — cập nhật tự động theo thời gian thực.</p>
            </div>
            <?php foreach (svst_menu('foot') as $col) : ?>
                <nav aria-label="<?php echo esc_attr($col['label']); ?>">
                    <h3><?php echo esc_html($col['label']); ?></h3>
                    <ul>
                        <?php foreach ($col['kids'] as $item) : ?>
                            <li><a href="<?php echo esc_url($item['url']); ?>"><?php echo esc_html($item['label']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
            <?php endforeach; ?>
            <div>
                <h3>Giải hàng đầu</h3>
                <ul>
                    <?php foreach ([39, 140, 135, 78, 61, 340] as $id) :
                        if (isset($catalog[$id])) : ?>
                            <li><a href="<?php echo esc_url(svst_url_league($catalog[$id])); ?>"><?php echo esc_html(svst_league_name($catalog[$id])); ?></a></li>
                        <?php endif;
                    endforeach; ?>
                </ul>
            </div>
        </div>
        <div class="m7-wrap m7-footer-bottom">
            <span>© <?php echo esc_html(wp_date('Y')); ?> <?php echo esc_html(get_bloginfo('name')); ?>. Thông tin chỉ mang tính tham khảo.</span>
            <nav class="m7-footer-menu" aria-label="Chính sách"><?php echo svst_menu_links('legal'); ?></nav>
            <a href="#m7-top">Lên đầu trang ↑</a>
        </div>
    </footer>
    <?php
}

function svst_h1(): string {
    $ctx = svst_route() ? svst_ctx() : null;
    if (!$ctx) {
        return is_singular() ? (string) get_the_title() : '';
    }
    return (string) ($ctx['h1'] ?? explode(' – ', (string) ($ctx['title'] ?? ''))[0]);
}

function svst_page_head(string $title, string $sub = '', array $crumbs = []): void {
    ?>
    <div class="m7-pagehead">
        <nav class="m7-crumbs" aria-label="Breadcrumb">
            <a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
            <?php foreach ($crumbs as $label => $url) : ?>
                <span aria-hidden="true">/</span>
                <?php if ($url) : ?><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a><?php else : ?><span aria-current="page"><?php echo esc_html($label); ?></span><?php endif; ?>
            <?php endforeach; ?>
        </nav>
        <?php if ($sub) : ?><p class="m7-pagehead-sub"><?php echo esc_html($sub); ?></p><?php endif; ?>
    </div>
    <?php
}

function svst_tip(string $html, string $label = 'Ghi chú'): string {
    return sprintf(
        ' <span class="m7-tip"><button type="button" class="m7-tip-btn" aria-label="%s" aria-expanded="false">!</button><span class="m7-tip-pop" role="tooltip">%s</span></span>',
        esc_attr($label),
        wp_kses_post($html)
    );
}

function svst_odds_legend(): string {
    return '<b>HDP</b> Kèo châu Á (– đội chấp, + được chấp)<br>'
        . '<b>1 · X · 2</b> Chủ thắng · Hòa · Khách thắng<br>'
        . '<b>T · X</b> Tài · Xỉu<br>'
        . '<b>L · C</b> Lẻ · Chẵn<br>'
        . '<b>GG · NG</b> Hai đội ghi bàn: Có · Không<br>'
        . '<i class="m7-is-up">▲</i> tăng · <i class="m7-is-down">▼</i> giảm so với giá mở cửa';
}

function svst_pick(array $options, $seed): string {
    return (string) $options[abs(crc32((string) $seed)) % count($options)];
}

function svst_form_vi(string $form): string {
    return implode('-', array_map(static fn ($c) => ['W' => 'T', 'D' => 'H', 'L' => 'B'][$c] ?? $c, str_split(strtoupper($form))));
}
