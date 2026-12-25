<?php
defined('ABSPATH') || exit;
?>
<aside class="s161-wing" aria-label="Cột phụ">
    <?php
    echo s161_section('Đọc tiếp', s161_post_grid(s161_posts(5, '', 1), 's161-articles-slim'));
    dynamic_sidebar('s161-wing');
    ?>
</aside>
