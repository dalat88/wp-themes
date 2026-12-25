<?php
defined('ABSPATH') || exit;
[$knc_total, $knc_leagues] = knc_keo_count();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="knc-jumpto" href="#main">Đến nội dung chính</a>
<div class="knc-site">
<div class="knc-ledge">
    <div class="knc-ledge-inbox">
        <span class="knc-ledge-dayitem"><?php echo esc_html(knc_date_label(knc_today())); ?> · GMT+7</span>
        <?php if ($knc_total) : ?>
            <a class="knc-ledge-amount" href="<?php echo esc_url(knc_url('odds')); ?>"><b><?php echo (int) $knc_total; ?></b> trận có kèo · <?php echo (int) $knc_leagues; ?> giải</a>
        <?php endif; ?>
        <nav class="knc-ledge-jumps" aria-label="Thông tin nhanh">
            <?php echo knc_menu_links('top'); ?>
        </nav>
        <span class="knc-age" title="Chỉ dành cho người từ 18 tuổi">18+</span>
    </div>
</div>

<header class="knc-mast">
    <div class="knc-mast-inbox"><?php echo knc_shell_toggle() . knc_logo('knc-mast-logotype') . knc_shell_nav() . knc_shell_find() . knc_shell_tools(); ?></div>
</header>
<?php echo knc_ticker(); ?>

<?php echo knc_shell_rail(); ?>

<?php if (!is_front_page()) : ?>
    <div class="knc-topstory"><h1 data-page-h1><?php echo esc_html(knc_h1()); ?></h1></div>
<?php endif; ?>
<main id="main" class="knc-leaf">
