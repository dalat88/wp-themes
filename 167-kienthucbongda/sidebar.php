<?php
defined('ABSPATH') || exit;
?>
<aside class="s298-beside" aria-label="Cột phụ">
    <?php
    echo s298_section('Đọc tiếp', s298_post_grid(s298_posts(5, '', 1), 's298-writings-slim'));
    dynamic_sidebar('s298-beside');
    ?>
</aside>
