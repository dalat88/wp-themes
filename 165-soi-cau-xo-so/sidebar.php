<?php
defined('ABSPATH') || exit;
?>
<aside class="s159-wing" aria-label="Cột phụ">
    <?php
    echo s159_section('Đọc tiếp', s159_post_grid(s159_posts(5, '', 1), 's159-articles-slim'));
    dynamic_sidebar('s159-wing');
    ?>
</aside>
