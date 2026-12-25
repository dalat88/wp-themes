<?php
defined('ABSPATH') || exit;
?>
<aside class="s126-edge" aria-label="Cột phụ">
    <?php
    echo s126_section('Đọc tiếp', s126_post_grid(s126_posts(5, '', 1), 's126-writings-slim'));
    dynamic_sidebar('s126-edge');
    ?>
</aside>
