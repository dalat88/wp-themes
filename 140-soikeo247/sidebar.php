<?php
defined('ABSPATH') || exit;
?>
<aside class="s221-edge" aria-label="Cột phụ">
    <?php
    echo s221_section('Đọc tiếp', s221_post_grid(s221_posts(5, '', 1), 's221-articles-slim'));
    dynamic_sidebar('s221-edge');
    ?>
</aside>
