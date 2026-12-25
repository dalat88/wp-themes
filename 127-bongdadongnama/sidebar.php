<?php
defined('ABSPATH') || exit;
?>
<aside class="s295-beside" aria-label="Cột phụ">
    <?php
    echo s295_section('Đọc tiếp', s295_post_grid(s295_posts(5, '', 1), 's295-writings-slim'));
    dynamic_sidebar('s295-beside');
    ?>
</aside>
