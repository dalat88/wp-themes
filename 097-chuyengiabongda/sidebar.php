<?php
defined('ABSPATH') || exit;
?>
<aside class="s233-lateral" aria-label="Cột phụ">
    <?php
    echo s233_section('Đọc tiếp', s233_post_grid(s233_posts(5, '', 1), 's233-writings-slim'));
    dynamic_sidebar('s233-lateral');
    ?>
</aside>
