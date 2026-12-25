<?php
defined('ABSPATH') || exit;
?>
<aside class="s193-edge" aria-label="Cột phụ">
    <?php
    echo s193_section('Đọc tiếp', s193_post_grid(s193_posts(5, '', 1), 's193-articles-slim'));
    dynamic_sidebar('s193-edge');
    ?>
</aside>
