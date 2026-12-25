<?php
defined('ABSPATH') || exit;
?>
<aside class="s207-sidepart" aria-label="Cột phụ">
    <?php
    echo s207_section('Đọc tiếp', s207_post_grid(s207_posts(5, '', 1), 's207-writings-slim'));
    dynamic_sidebar('s207-sidepart');
    ?>
</aside>
