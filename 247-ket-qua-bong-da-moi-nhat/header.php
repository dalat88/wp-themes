<?php
defined('ABSPATH') || exit;
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <a class="s110-passover" href="#s110-prime">Tới nội dung chính</a>
    <?php load_template(get_stylesheet_directory() . '/parts/shell-header.php', false); ?>
    <main id="s110-prime" class="s110-prime">
