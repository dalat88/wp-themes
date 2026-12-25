<?php
defined('ABSPATH') || exit;
[$knli_total, $knli_leagues] = knli_keo_count();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="knli-passover" href="#main">Đến nội dung chính</a>
<div class="knli-site">
<div class="knli-plank">
    <div class="knli-plank-inlay">
        <span class="knli-plank-date"><?php echo esc_html(knli_date_label(knli_today())); ?> · GMT+7</span>
        <?php if ($knli_total) : ?>
            <a class="knli-plank-amount" href="<?php echo esc_url(knli_url('odds')); ?>"><b><?php echo (int) $knli_total; ?></b> trận có kèo · <?php echo (int) $knli_leagues; ?> giải</a>
        <?php endif; ?>
        <nav class="knli-plank-anchors" aria-label="Thông tin nhanh">
            <?php echo knli_menu_links('top'); ?>
        </nav>
        <span class="knli-age" title="Chỉ dành cho người từ 18 tuổi">18+</span>
    </div>
</div>

<header class="knli-mast">
    <div class="knli-mast-inlay"><?php echo knli_shell_toggle() . knli_logo('knli-mast-symbol') . knli_shell_nav() . knli_shell_find() . knli_shell_tools(); ?></div>
</header>


<?php echo knli_shell_rail(); ?>

<?php if (!is_front_page()) : ?>
    <div class="knli-topstory"><h1 data-page-h1><?php echo esc_html(knli_h1()); ?></h1></div>
<?php endif; ?>
<main id="main" class="knli-sheetpage">
