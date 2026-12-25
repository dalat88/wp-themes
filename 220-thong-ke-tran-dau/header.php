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
    <a class="s126-skipto" href="#s126-chief">Tới nội dung chính</a>
    <?php load_template(get_stylesheet_directory() . '/parts/shell-header.php', false); ?>
    <main id="s126-chief" class="s126-chief">
