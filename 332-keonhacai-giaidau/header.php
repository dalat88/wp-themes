<?php
defined('ABSPATH') || exit;
[$kngd_total, $kngd_leagues] = kngd_keo_count();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="kngd-bypass" href="#main">Đến nội dung chính</a>
<div class="kngd-site">
<div class="kngd-ledge">
    <div class="kngd-ledge-inbox">
        <span class="kngd-ledge-thisday"><?php echo esc_html(kngd_date_label(kngd_today())); ?> · GMT+7</span>
        <?php if ($kngd_total) : ?>
            <a class="kngd-ledge-number" href="<?php echo esc_url(kngd_url('odds')); ?>"><b><?php echo (int) $kngd_total; ?></b> trận có kèo · <?php echo (int) $kngd_leagues; ?> giải</a>
        <?php endif; ?>
        <nav class="kngd-ledge-urls" aria-label="Thông tin nhanh">
            <?php echo kngd_menu_links('top'); ?>
        </nav>
        <span class="kngd-age" title="Chỉ dành cho người từ 18 tuổi">18+</span>
    </div>
</div>

<header class="kngd-mast">
    <div class="kngd-mast-inbox"><?php echo kngd_shell_toggle() . kngd_logo('kngd-mast-symbol') . kngd_shell_nav() . kngd_shell_find() . kngd_shell_tools(); ?></div>
</header>


<?php echo kngd_shell_rail(); ?>

<?php if (!is_front_page()) : ?>
    <div class="kngd-titleline"><h1 data-page-h1><?php echo esc_html(kngd_h1()); ?></h1></div>
<?php endif; ?>
<main id="main" class="kngd-document">
