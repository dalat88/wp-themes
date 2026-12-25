<?php
defined('ABSPATH') || exit;
?>
<aside class="s265-wing" aria-label="Cột phụ">
    <?php
    echo s265_section('Đọc tiếp', s265_post_grid(s265_posts(5, '', 1), 's265-articles-slim'));
    dynamic_sidebar('s265-wing');
    ?>
</aside>
