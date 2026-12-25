<?php
defined('ABSPATH') || exit;

require_once __DIR__ . '/inc/core/bootstrap.php';

foreach (GL_SITE['load'] as $gl_file) {
    require_once __DIR__ . '/inc/' . $gl_file . '.php';
}
unset($gl_file);
