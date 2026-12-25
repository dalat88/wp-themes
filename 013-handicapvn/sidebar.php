<?php
defined('ABSPATH') || exit;
?>
<aside class="s224-edge" aria-label="Cột phụ">
    <?php
    echo s224_section('Đọc tiếp', s224_post_grid(s224_posts(5, '', 1), 's224-writings-slim'));
    dynamic_sidebar('s224-edge');
    ?>
</aside>
