<?php
defined('ABSPATH') || exit;
[$knah_total, $knah_leagues] = knah_keo_count();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="knah-passover" href="#main">Đến nội dung chính</a>
<div class="knah-site">
<div class="knah-rod">
    <div class="knah-rod-inlay">
        <span class="knah-rod-date"><?php echo esc_html(knah_date_label(knah_today())); ?> · GMT+7</span>
        <?php if ($knah_total) : ?>
            <a class="knah-rod-number" href="<?php echo esc_url(knah_url('odds')); ?>"><b><?php echo (int) $knah_total; ?></b> trận có kèo · <?php echo (int) $knah_leagues; ?> giải</a>
        <?php endif; ?>
        <nav class="knah-rod-shortcuts" aria-label="Thông tin nhanh">
            <?php echo knah_menu_links('top'); ?>
        </nav>
        <span class="knah-age" title="Chỉ dành cho người từ 18 tuổi">18+</span>
    </div>
</div>

<header class="knah-mast">
    <div class="knah-mast-inlay"><?php echo knah_shell_toggle() . knah_logo('knah-mast-emblem') . knah_shell_nav() . knah_shell_find() . knah_shell_tools(); ?></div>
</header>


<?php echo knah_shell_rail(); ?>

<?php if (!is_front_page()) : ?>
    <div class="knah-titleline"><h1 data-page-h1><?php echo esc_html(knah_h1()); ?></h1></div>
<?php endif; ?>
<main id="main" class="knah-sheetpage">
