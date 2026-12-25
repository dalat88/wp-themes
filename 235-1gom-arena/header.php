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
<a class="goar-bypass" href="#main">Đến nội dung chính</a>
<div class="goar-casing">
<?php get_template_part('parts/shell-header'); ?>
    <div class="goar-bigtitle"><h1 data-page-h1><?php echo esc_html(goar_h1()); ?></h1></div>
    <main id="main" class="goar-canvas">
