<?php
defined('ABSPATH') || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="ncb-bypass" href="#main">Đến nội dung chính</a>
<div class="ncb-framebox">
<?php get_template_part('parts/shell-header'); ?>
    <div class="ncb-maintitle"><h1 data-page-h1><?php echo esc_html(ncb_h1()); ?></h1></div>
    <main id="main" class="ncb-leaf">
