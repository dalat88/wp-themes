<?php
defined('ABSPATH') || exit;
?>
<aside class="s230-edge" aria-label="Cột phụ">
    <?php
    echo s230_section('Đọc tiếp', s230_post_grid(s230_posts(5, '', 1), 's230-articles-slim'));
    dynamic_sidebar('s230-edge');
    ?>
</aside>
