<?php
defined('ABSPATH') || exit;
get_template_part('parts/post-loop', null, array('title' => 'Tin tức bóng đá', 'lead' => tlp_seo_text('news', 'short'), 'intro' => 'news'));
