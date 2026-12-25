<?php
defined('ABSPATH') || exit;
?>
<aside class="s105-edge" aria-label="Cột phụ">
    <?php
    echo s105_section('Đọc tiếp', s105_post_grid(s105_posts(5, '', 1), 's105-stories-slim'));
    dynamic_sidebar('s105-edge');
    ?>
</aside>
