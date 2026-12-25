<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (FT_SITE['load'] as $ft_file) {
    require_once __DIR__ . '/inc/' . $ft_file . '.php';
}
unset($ft_file);
