<?php
defined('ABSPATH') || exit;
?>
<aside class="s155-edge" aria-label="Cột phụ">
    <?php
    echo s155_section('Đọc tiếp', s155_post_grid(s155_posts(5, '', 1), 's155-articles-slim'));
    dynamic_sidebar('s155-edge');
    ?>
</aside>
