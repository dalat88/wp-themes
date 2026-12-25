<?php
defined('ABSPATH') || exit;
?>
<aside class="s125-edge" aria-label="Cột phụ">
    <?php
    echo s125_section('Đọc tiếp', s125_post_grid(s125_posts(5, '', 1), 's125-stories-slim'));
    dynamic_sidebar('s125-edge');
    ?>
</aside>
