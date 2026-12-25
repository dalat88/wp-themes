<?php
defined('ABSPATH') || exit;
[$knmw_total, $knmw_leagues] = knmw_keo_count();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="knmw-bypass" href="#main">Đến nội dung chính</a>
<div class="knmw-site">
<div class="knmw-ledge">
    <div class="knmw-ledge-inset">
        <span class="knmw-ledge-dayone"><?php echo esc_html(knmw_date_label(knmw_today())); ?> · GMT+7</span>
        <?php if ($knmw_total) : ?>
            <a class="knmw-ledge-total" href="<?php echo esc_url(knmw_url('odds')); ?>"><b><?php echo (int) $knmw_total; ?></b> trận có kèo · <?php echo (int) $knmw_leagues; ?> giải</a>
        <?php endif; ?>
        <nav class="knmw-ledge-jumps" aria-label="Thông tin nhanh">
            <?php echo knmw_menu_links('top'); ?>
        </nav>
        <span class="knmw-age" title="Chỉ dành cho người từ 18 tuổi">18+</span>
    </div>
</div>

<header class="knmw-mast">
    <div class="knmw-mast-inset"><?php echo knmw_shell_toggle() . knmw_logo('knmw-mast-emblem') . knmw_shell_nav() . knmw_shell_find() . knmw_shell_tools(); ?></div>
</header>


<?php echo knmw_shell_rail(); ?>

<?php if (!is_front_page()) : ?>
    <div class="knmw-bigtitle"><h1 data-page-h1><?php echo esc_html(knmw_h1()); ?></h1></div>
<?php endif; ?>
<main id="main" class="knmw-leaf">
