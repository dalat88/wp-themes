<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (GML_SITE['load'] as $gml_file) {
    require_once __DIR__ . '/inc/' . $gml_file . '.php';
}
unset($gml_file);
