<?php
defined('ABSPATH') || exit;
[$knou_total, $knou_leagues] = knou_keo_count();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="knou-bypass" href="#main">Đến nội dung chính</a>
<div class="knou-site">
<div class="knou-rod">
    <div class="knou-rod-inset">
        <span class="knou-rod-daycell"><?php echo esc_html(knou_date_label(knou_today())); ?> · GMT+7</span>
        <?php if ($knou_total) : ?>
            <a class="knou-rod-sum" href="<?php echo esc_url(knou_url('odds')); ?>"><b><?php echo (int) $knou_total; ?></b> trận có kèo · <?php echo (int) $knou_leagues; ?> giải</a>
        <?php endif; ?>
        <nav class="knou-rod-urls" aria-label="Thông tin nhanh">
            <?php echo knou_menu_links('top'); ?>
        </nav>
        <span class="knou-age" title="Chỉ dành cho người từ 18 tuổi">18+</span>
    </div>
</div>

<header class="knou-mast">
    <div class="knou-mast-inset"><?php echo knou_shell_toggle() . knou_logo('knou-mast-logotype') . knou_shell_nav() . knou_shell_find() . knou_shell_tools(); ?></div>
</header>


<?php echo knou_shell_rail(); ?>

<?php if (!is_front_page()) : ?>
    <div class="knou-bigtitle"><h1 data-page-h1><?php echo esc_html(knou_h1()); ?></h1></div>
<?php endif; ?>
<main id="main" class="knou-leaf">
