<?php
defined('ABSPATH') || exit;
?>
<aside class="s237-edge" aria-label="Cột phụ">
    <?php
    echo s237_section('Đọc tiếp', s237_post_grid(s237_posts(5, '', 1), 's237-writings-slim'));
    dynamic_sidebar('s237-edge');
    ?>
</aside>
