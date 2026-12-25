<?php
defined('ABSPATH') || exit;
?>
<aside class="s248-edge" aria-label="Cột phụ">
    <?php
    echo s248_section('Đọc tiếp', s248_post_grid(s248_posts(5, '', 1), 's248-articles-slim'));
    dynamic_sidebar('s248-edge');
    ?>
</aside>
