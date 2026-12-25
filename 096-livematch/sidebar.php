<?php
defined('ABSPATH') || exit;
?>
<aside class="s206-edge" aria-label="Cột phụ">
    <?php
    echo s206_section('Đọc tiếp', s206_post_grid(s206_posts(5, '', 1), 's206-writings-slim'));
    dynamic_sidebar('s206-edge');
    ?>
</aside>
