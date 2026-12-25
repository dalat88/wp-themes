<?php
defined('ABSPATH') || exit;
?>
<aside class="s292-edge" aria-label="Cột phụ">
    <?php
    echo s292_section('Đọc tiếp', s292_post_grid(s292_posts(5, '', 1), 's292-writings-slim'));
    dynamic_sidebar('s292-edge');
    ?>
</aside>
