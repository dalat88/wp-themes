<?php
defined('ABSPATH') || exit;
?>
<aside class="s240-edge" aria-label="Cột phụ">
    <?php
    echo s240_section('Đọc tiếp', s240_post_grid(s240_posts(5, '', 1), 's240-writings-slim'));
    dynamic_sidebar('s240-edge');
    ?>
</aside>
