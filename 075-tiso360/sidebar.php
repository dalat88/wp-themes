<?php
defined('ABSPATH') || exit;
?>
<aside class="s204-beside" aria-label="Cột phụ">
    <?php
    echo s204_section('Đọc tiếp', s204_post_grid(s204_posts(5, '', 1), 's204-pieces-slim'));
    dynamic_sidebar('s204-beside');
    ?>
</aside>
