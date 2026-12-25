<?php
defined('ABSPATH') || exit;
[$knkq_total, $knkq_leagues] = knkq_keo_count();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="knkq-leap" href="#main">Đến nội dung chính</a>
<div class="knkq-site">
<div class="knkq-rod">
    <div class="knkq-rod-within">
        <span class="knkq-rod-date"><?php echo esc_html(knkq_date_label(knkq_today())); ?> · GMT+7</span>
        <?php if ($knkq_total) : ?>
            <a class="knkq-rod-amount" href="<?php echo esc_url(knkq_url('odds')); ?>"><b><?php echo (int) $knkq_total; ?></b> trận có kèo · <?php echo (int) $knkq_leagues; ?> giải</a>
        <?php endif; ?>
        <nav class="knkq-rod-pointers" aria-label="Thông tin nhanh">
            <?php echo knkq_menu_links('top'); ?>
        </nav>
        <span class="knkq-age" title="Chỉ dành cho người từ 18 tuổi">18+</span>
    </div>
</div>

<header class="knkq-mast">
    <div class="knkq-mast-within"><?php echo knkq_shell_toggle() . knkq_logo('knkq-mast-logotype') . knkq_shell_nav() . knkq_shell_find() . knkq_shell_tools(); ?></div>
</header>


<?php echo knkq_shell_rail(); ?>

<?php if (!is_front_page()) : ?>
    <div class="knkq-topstory"><h1 data-page-h1><?php echo esc_html(knkq_h1()); ?></h1></div>
<?php endif; ?>
<main id="main" class="knkq-leaf">
