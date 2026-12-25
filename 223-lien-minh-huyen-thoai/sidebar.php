<?php
defined('ABSPATH') || exit;
?>
<aside class="s182-edge" aria-label="Cột phụ">
    <?php
    echo s182_section('Đọc tiếp', s182_post_grid(s182_posts(5, '', 1), 's182-newslist-slim'));
    dynamic_sidebar('s182-edge');
    ?>
</aside>
