<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (S202_SITE['load'] as $s202_file) {
    require_once __DIR__ . '/inc/' . $s202_file . '.php';
}
unset($s202_file);
