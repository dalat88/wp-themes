<?php
defined('ABSPATH') || exit;
?>
<aside class="s223-edge" aria-label="Cột phụ">
    <?php
    echo s223_section('Đọc tiếp', s223_post_grid(s223_posts(5, '', 1), 's223-pieces-slim'));
    dynamic_sidebar('s223-edge');
    ?>
</aside>
