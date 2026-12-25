<?php
defined('ABSPATH') || exit;
[$knpr_total, $knpr_leagues] = knpr_keo_count();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="knpr-jumpto" href="#main">Đến nội dung chính</a>
<div class="knpr-site">
<div class="knpr-beam">
    <div class="knpr-beam-inset">
        <span class="knpr-beam-dayone"><?php echo esc_html(knpr_date_label(knpr_today())); ?> · GMT+7</span>
        <?php if ($knpr_total) : ?>
            <a class="knpr-beam-total" href="<?php echo esc_url(knpr_url('odds')); ?>"><b><?php echo (int) $knpr_total; ?></b> trận có kèo · <?php echo (int) $knpr_leagues; ?> giải</a>
        <?php endif; ?>
        <nav class="knpr-beam-urls" aria-label="Thông tin nhanh">
            <?php echo knpr_menu_links('top'); ?>
        </nav>
        <span class="knpr-age" title="Chỉ dành cho người từ 18 tuổi">18+</span>
    </div>
</div>

<header class="knpr-mast">
    <div class="knpr-mast-inset"><?php echo knpr_shell_toggle() . knpr_logo('knpr-mast-symbol') . knpr_shell_nav() . knpr_shell_find() . knpr_shell_tools(); ?></div>
</header>
<?php echo knpr_ticker(); ?>

<?php echo knpr_shell_rail(); ?>

<?php if (!is_front_page()) : ?>
    <div class="knpr-bigtitle"><h1 data-page-h1><?php echo esc_html(knpr_h1()); ?></h1></div>
<?php endif; ?>
<main id="main" class="knpr-sheetpage">
