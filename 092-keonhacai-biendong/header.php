<?php
defined('ABSPATH') || exit;
[$knbd_total, $knbd_leagues] = knbd_keo_count();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="knbd-passover" href="#main">Đến nội dung chính</a>
<div class="knbd-site">
<div class="knbd-rod">
    <div class="knbd-rod-inlay">
        <span class="knbd-rod-date"><?php echo esc_html(knbd_date_label(knbd_today())); ?> · GMT+7</span>
        <?php if ($knbd_total) : ?>
            <a class="knbd-rod-number" href="<?php echo esc_url(knbd_url('odds')); ?>"><b><?php echo (int) $knbd_total; ?></b> trận có kèo · <?php echo (int) $knbd_leagues; ?> giải</a>
        <?php endif; ?>
        <nav class="knbd-rod-pointers" aria-label="Thông tin nhanh">
            <?php echo knbd_menu_links('top'); ?>
        </nav>
        <span class="knbd-age" title="Chỉ dành cho người từ 18 tuổi">18+</span>
    </div>
</div>

<header class="knbd-mast">
    <div class="knbd-mast-inlay"><?php echo knbd_shell_toggle() . knbd_logo('knbd-mast-emblem') . knbd_shell_nav() . knbd_shell_find() . knbd_shell_tools(); ?></div>
</header>
<?php echo knbd_ticker(); ?>

<?php echo knbd_shell_rail(); ?>

<?php if (!is_front_page()) : ?>
    <div class="knbd-heading"><h1 data-page-h1><?php echo esc_html(knbd_h1()); ?></h1></div>
<?php endif; ?>
<main id="main" class="knbd-sheetpage">
