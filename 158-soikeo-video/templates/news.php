<?php
defined('ABSPATH') || exit;
get_template_part('parts/post-loop', null, array('title' => 'Tin tức bóng đá', 'lead' => skvd_seo_text('news', 'short'), 'intro' => 'news'));
