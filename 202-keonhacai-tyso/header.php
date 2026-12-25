<?php
defined('ABSPATH') || exit;
[$knlv_total, $knlv_leagues] = knlv_keo_count();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="knlv-jumpto" href="#main">Đến nội dung chính</a>
<div class="knlv-site">
<div class="knlv-ledge">
    <div class="knlv-ledge-inner">
        <span class="knlv-ledge-dayitem"><?php echo esc_html(knlv_date_label(knlv_today())); ?> · GMT+7</span>
        <?php if ($knlv_total) : ?>
            <a class="knlv-ledge-number" href="<?php echo esc_url(knlv_url('odds')); ?>"><b><?php echo (int) $knlv_total; ?></b> trận có kèo · <?php echo (int) $knlv_leagues; ?> giải</a>
        <?php endif; ?>
        <nav class="knlv-ledge-urls" aria-label="Thông tin nhanh">
            <?php echo knlv_menu_links('top'); ?>
        </nav>
        <span class="knlv-age" title="Chỉ dành cho người từ 18 tuổi">18+</span>
    </div>
</div>

<header class="knlv-mast">
    <div class="knlv-mast-inner"><?php echo knlv_shell_toggle() . knlv_logo('knlv-mast-symbol') . knlv_shell_nav() . knlv_shell_find() . knlv_shell_tools(); ?></div>
</header>
<?php echo knlv_ticker(); ?>

<?php echo knlv_shell_rail(); ?>

<?php if (!is_front_page()) : ?>
    <div class="knlv-bigtitle"><h1 data-page-h1><?php echo esc_html(knlv_h1()); ?></h1></div>
<?php endif; ?>
<main id="main" class="knlv-leaf">
