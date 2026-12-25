<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (UTOU_SITE['load'] as $utou_file) {
    require_once __DIR__ . '/inc/' . $utou_file . '.php';
}
unset($utou_file);
