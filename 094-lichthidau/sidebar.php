<?php
defined('ABSPATH') || exit;
?>
<aside class="s212-edge" aria-label="Cột phụ">
    <?php
    echo s212_section('Đọc tiếp', s212_post_grid(s212_posts(5, '', 1), 's212-newslist-slim'));
    dynamic_sidebar('s212-edge');
    ?>
</aside>
