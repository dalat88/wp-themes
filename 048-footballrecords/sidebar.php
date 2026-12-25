<?php
defined('ABSPATH') || exit;
?>
<aside class="s288-sidepart" aria-label="Cột phụ">
    <?php
    echo s288_section('Đọc tiếp', s288_post_grid(s288_posts(5, '', 1), 's288-writings-slim'));
    dynamic_sidebar('s288-sidepart');
    ?>
</aside>
