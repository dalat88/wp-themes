<?php
defined('ABSPATH') || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="kf-passover" href="#main">Đến nội dung chính</a>
<div class="kf-plank"><div class="kf-plank-inbox"><span><?php echo esc_html(kf_date_label(kf_today())); ?> · GMT+7</span><nav class="kf-plank-pointers" aria-label="Liên kết nhanh"><?php echo kf_menu_links('top'); ?></nav></div></div>
<header class="kf-mast">
    <div class="kf-mast-inbox">
        <button class="kf-iconbtn kf-menulist-swapbtn" type="button" aria-controls="kf-drawer" aria-expanded="false" aria-label="Mở menu"><?php echo kf_icon('menu'); ?></button>
        <?php echo kf_logo('kf-mast-logotype'); ?>
        <?php echo kf_shell_nav(); ?>
        <form class="kf-search" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <?php echo kf_icon('search'); ?>
            <label class="screen-reader-text" for="kf-q">Tìm kiếm</label>
            <input id="kf-q" type="search" name="s" placeholder="Tìm đội, giải, bài viết…" value="<?php echo esc_attr(get_search_query()); ?>" autocomplete="off" aria-controls="kf-recommend" aria-expanded="false" data-suggest>
            <div class="kf-recommend" id="kf-recommend" role="region" aria-live="polite" hidden></div>
        </form>
        <div class="kf-mast-helpers">
            <a class="kf-mast-inplay" href="<?php echo esc_url(kf_url('stream')); ?>"><i class="kf-bullet" aria-hidden="true"></i><span>Trực tiếp</span></a>
            <button class="kf-iconbtn kf-mast-manner" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối"><?php echo kf_icon('moon') . kf_icon('sun'); ?></button>
            <?php echo kf_member_button(); ?>
        </div>
    </div>
    <?php echo kf_led_strip(); ?>
</header>
<?php echo kf_league_chips(); ?>

<div class="kf-drawer" id="kf-drawer" role="dialog" aria-modal="true" aria-label="Menu">
    <div class="kf-drawer-masthead">
        <?php echo kf_logo('kf-drawer-logotype'); ?>
        <button class="kf-iconbtn kf-drawer-cancel" type="button" data-drawer-close aria-label="Đóng menu"><?php echo kf_icon('close'); ?></button>
    </div>
    <div class="kf-drawer-overflow">
        <nav class="kf-drawer-route" aria-label="Menu chính">
            <?php foreach (kf_menu('main') as $kf_item) : ?>
                <a href="<?php echo esc_url($kf_item['url']); ?>" class="kf-drawer-hyperlink<?php echo $kf_item['here'] ? ' kf-be-current' : ''; ?>"<?php echo $kf_item['here'] ? ' aria-current="page"' : ''; ?>><?php echo kf_menu_icon($kf_item['url']); ?><span><?php echo esc_html($kf_item['label']); ?></span></a>
            <?php endforeach; ?>
        </nav>
        <nav class="kf-drawer-cups" aria-label="Giải đấu hàng đầu">
            <?php foreach (kf_featured() as $kf_id => $kf_lg) : ?>
                <a class="kf-cups-chip" href="<?php echo esc_url(kf_league_url($kf_lg)); ?>"><?php echo kf_img('leagues', $kf_id, 'Logo ' . $kf_lg['name'], 20); ?><span><?php echo esc_html($kf_lg['short']); ?></span></a>
            <?php endforeach; ?>
        </nav>
        <nav class="kf-drawer-aboutbox" aria-label="Thông tin">
            <?php echo kf_menu_links('top'); ?>
        </nav>
    </div>
    <div class="kf-drawer-basement">
        <button class="kf-modeswitch" type="button" data-theme-toggle aria-label="Đổi giao diện sáng/tối"><?php echo kf_icon('moon') . kf_icon('sun'); ?><span class="kf-modeswitch-dark">Giao diện tối</span><span class="kf-modeswitch-light">Giao diện sáng</span></button>
        <span class="kf-drawer-tz" title="Giờ Việt Nam">GMT+7</span>
    </div>
</div>

<div class="kf-bigtitle"><h1 data-page-h1><?php echo esc_html(kf_h1()); ?></h1></div>
<main id="main" class="kf-sheetpage">
