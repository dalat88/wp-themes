<?php
defined('ABSPATH') || exit;
[$knts_total, $knts_leagues] = knts_keo_count();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="knts-bypass" href="#main">Đến nội dung chính</a>
<div class="knts-site">
<div class="knts-ledge">
    <div class="knts-ledge-inward">
        <span class="knts-ledge-date"><?php echo esc_html(knts_date_label(knts_today())); ?> · GMT+7</span>
        <?php if ($knts_total) : ?>
            <a class="knts-ledge-sum" href="<?php echo esc_url(knts_url('odds')); ?>"><b><?php echo (int) $knts_total; ?></b> trận có kèo · <?php echo (int) $knts_leagues; ?> giải</a>
        <?php endif; ?>
        <nav class="knts-ledge-jumps" aria-label="Thông tin nhanh">
            <?php echo knts_menu_links('top'); ?>
        </nav>
        <span class="knts-age" title="Chỉ dành cho người từ 18 tuổi">18+</span>
    </div>
</div>

<header class="knts-mast">
    <div class="knts-mast-inward"><?php echo knts_shell_toggle() . knts_logo('knts-mast-logotype') . knts_shell_nav() . knts_shell_find() . knts_shell_tools(); ?></div>
</header>
<?php echo knts_ticker(); ?>

<?php echo knts_shell_rail(); ?>

<?php if (!is_front_page()) : ?>
    <div class="knts-bigtitle"><h1 data-page-h1><?php echo esc_html(knts_h1()); ?></h1></div>
<?php endif; ?>
<main id="main" class="knts-leaf">
