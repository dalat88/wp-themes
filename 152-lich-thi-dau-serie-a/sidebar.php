<?php
defined('ABSPATH') || exit;
?>
<aside class="s118-edge" aria-label="Cột phụ">
    <?php
    echo s118_section('Đọc tiếp', s118_post_grid(s118_posts(5, '', 1), 's118-articles-slim'));
    dynamic_sidebar('s118-edge');
    ?>
</aside>
